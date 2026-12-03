<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SchoolSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SchoolSubmissionController extends Controller
{
    public function create(Product $product): View
    {
        abort_unless($product->is_active && $product->type === Product::TYPE_SCHOOL_PACKAGE, 404);

        return view('school-submissions.create', compact('product'));
    }

    /** Creates the submission. Payment only opens after the admin approves it. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'school_name' => ['required', 'string', 'max:150'],
            'pic_name' => ['required', 'string', 'max:100'],
            'pic_phone' => ['required', 'regex:/^[0-9+\- ]{8,20}$/'],
            'participant_count' => ['required', 'integer', 'min:1', 'max:1000'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
        ], [
            'school_name.required' => 'Nama sekolah wajib diisi.',
            'pic_name.required' => 'Nama penanggung jawab wajib diisi.',
            'pic_phone.required' => 'Nomor telepon wajib diisi.',
            'pic_phone.regex' => 'Nomor telepon tidak valid (8 sampai 20 digit).',
            'participant_count.required' => 'Jumlah peserta wajib diisi.',
            'visit_date.after_or_equal' => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
        ]);

        $product = Product::active()->ofType(Product::TYPE_SCHOOL_PACKAGE)->findOrFail($data['product_id']);
        $count = (int) $data['participant_count'];

        if ($product->min_participants && $count < $product->min_participants) {
            throw ValidationException::withMessages([
                'participant_count' => 'Minimal ' . $product->min_participants . ' peserta untuk paket ini.',
            ]);
        }

        $unitPrice = (float) $product->price;
        $total = round($unitPrice * $count, 2); // calculated on the server

        $order = DB::transaction(function () use ($request, $data, $product, $count, $unitPrice, $total) {
            $order = Order::create([
                'order_code' => Order::generateCode(),
                'user_id' => $request->user()->id,
                'order_type' => Order::TYPE_SCHOOL,
                'visit_date' => $data['visit_date'],
                'total_amount' => $total,
                'status' => Order::STATUS_PENDING_REVIEW,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $count,
                'unit_price' => $unitPrice,
                'subtotal' => $total,
            ]);

            SchoolSubmission::create([
                'order_id' => $order->id,
                'school_name' => $data['school_name'],
                'pic_name' => $data['pic_name'],
                'pic_phone' => $data['pic_phone'],
                'participant_count' => $count,
                'review_status' => SchoolSubmission::STATUS_PENDING,
            ]);

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pengajuan terkirim. Pembayaran dibuka setelah admin menyetujui.');
    }
}
