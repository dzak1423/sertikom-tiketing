<?php

namespace App\Services;

use App\Models\ETicket;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PaymentService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Creates a pending Payment and returns the Midtrans hosted payment page URL.
     * The amount always comes from the order total stored on the server.
     */
    public function createTransaction(Order $order): string
    {
        $order->loadMissing('user');

        $amount = (int) round((float) $order->total_amount);
        $attempt = $order->payments()->count() + 1;
        $midtransOrderId = $order->order_code . '-' . $attempt; // new id for every attempt

        $result = (object) Snap::createTransaction([
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => $order->user->name,
                'email' => $order->user->email,
            ],
            'item_details' => [[
                'id' => $order->order_code,
                'price' => $amount,
                'quantity' => 1,
                'name' => 'Pesanan ' . $order->order_code,
            ]],
            // After paying, Midtrans sends the customer here and we verify from the server
            'callbacks' => ['finish' => route('payments.check', $order)],
        ]);

        Payment::create([
            'order_id' => $order->id,
            'midtrans_order_id' => $midtransOrderId,
            'amount' => $amount,
            'status' => Payment::STATUS_PENDING,
            'snap_token' => $result->token ?? null,
        ]);

        return $result->redirect_url;
    }

    /** Asks Midtrans for the real status (never trusts the browser) and updates our records. */
    public function syncStatus(Payment $payment): Payment
    {
        try {
            $result = (object) Transaction::status($payment->midtrans_order_id);
        } catch (\Throwable $e) {
            return $payment; // transaction not created at Midtrans yet
        }

        $status = $result->transaction_status ?? null;
        $fraud = $result->fraud_status ?? null;
        $gross = (int) round((float) ($result->gross_amount ?? 0));

        $payment->update([
            'method' => $result->payment_type ?? $payment->method,
            'transaction_id' => $result->transaction_id ?? $payment->transaction_id,
            'raw_response' => json_decode(json_encode($result), true),
        ]);

        $isPaid = $status === 'settlement' || ($status === 'capture' && $fraud === 'accept');

        if ($isPaid && $gross === (int) round((float) $payment->amount)) {
            return $this->markPaid($payment);
        }

        if (in_array($status, ['expire', 'cancel', 'deny'], true)) {
            $payment->update([
                'status' => $status === 'expire' ? Payment::STATUS_EXPIRED : Payment::STATUS_FAILED,
            ]);
        }

        return $payment->refresh();
    }

    private function markPaid(Payment $payment): Payment
    {
        DB::transaction(function () use ($payment) {
            $locked = Payment::lockForUpdate()->find($payment->id);

            if ($locked->status === Payment::STATUS_PAID) {
                return; // webhook and manual check can both arrive
            }

            $locked->update(['status' => Payment::STATUS_PAID, 'paid_at' => now()]);

            $order = Order::lockForUpdate()->find($locked->order_id);

            if ($order->status === Order::STATUS_PENDING_PAYMENT) {
                $order->update(['status' => Order::STATUS_PAID]);
            }

            if (! $order->eTickets()->exists()) {
                ETicket::create([
                    'order_id' => $order->id,
                    'ticket_code' => ETicket::generateCode(),
                    'status' => ETicket::STATUS_VALID,
                    'issued_at' => now(),
                ]);
            }
        });

        return $payment->refresh();
    }
}
