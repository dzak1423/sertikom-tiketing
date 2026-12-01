<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** Order form for a general ticket. */
    public function create(Product $product): View
    {
        abort_unless($product->is_active && $product->type === Product::TYPE_TICKET, 404);

        return view('orders.create', compact('product'));
    }

    /** Creates the order. The total is calculated here on the server, never taken from the form. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
        ], [
            'visit_date.required' => 'Tanggal kunjungan wajib diisi.',
            'visit_date.after_or_equal' => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
            'quantity.required' => 'Jumlah tiket wajib diisi.',
            'quantity.min' => 'Jumlah tiket minimal 1.',
            'quantity.max' => 'Jumlah tiket maksimal 50 per pesanan.',
        ]);

        $product = Product::active()->ofType(Product::TYPE_TICKET)->findOrFail($data['product_id']);
        $quantity = (int) $data['quantity'];
        $unitPrice = (float) $product->price;
        $subtotal = round($unitPrice * $quantity, 2);

        $order = DB::transaction(function () use ($request, $data, $product, $quantity, $unitPrice, $subtotal) {
            $order = Order::create([
                'order_code' => Order::generateCode(),
                'user_id' => $request->user()->id,
                'order_type' => Order::TYPE_GENERAL,
                'visit_date' => $data['visit_date'],
                'total_amount' => $subtotal,
                'status' => Order::STATUS_PENDING_PAYMENT,
                'expires_at' => now()->addDay(),
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,   // copy of the price at order time
                'subtotal' => $subtotal,
            ]);

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan dibuat. Silakan lanjut ke pembayaran.');
    }

    public function index(Request $request): View
    {
        $orders = $request->user()->orders()
            ->with(['items.product', 'payments'])   // eager loading (N+1 fix)
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load(['items.product', 'schoolSubmission', 'payments', 'eTickets']);

        return view('orders.show', compact('order'));
    }
}
