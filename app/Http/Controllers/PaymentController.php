<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $payments)
    {
    }

    /** "Bayar" button: create the Midtrans transaction and send the customer to the payment page. */
    public function store(Order $order): RedirectResponse
    {
        Gate::authorize('pay', $order);

        try {
            $url = $this->payments->createTransaction($order);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('orders.show', $order)
                ->with('error', 'Gagal membuat transaksi pembayaran. Periksa MIDTRANS_SERVER_KEY di .env.');
        }

        return redirect()->away($url);
    }

    /** Midtrans sends the customer back here. We verify from the server, then issue the e-ticket. */
    public function check(Order $order): RedirectResponse
    {
        Gate::authorize('view', $order);

        $order->payments()
            ->where('status', Payment::STATUS_PENDING)
            ->get()
            ->each(fn (Payment $payment) => $this->payments->syncStatus($payment));

        $order->refresh();

        if (in_array($order->status, [Order::STATUS_PAID, Order::STATUS_COMPLETED], true)) {
            return redirect()->route('tickets.show', $order)
                ->with('success', 'Pembayaran lunas. Ini e-ticket kamu.');
        }

        return redirect()->route('orders.show', $order)
            ->with('info', 'Pembayaran belum terverifikasi. Selesaikan pembayaran lalu cek status lagi.');
    }
}
