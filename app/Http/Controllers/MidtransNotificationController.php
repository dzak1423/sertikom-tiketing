<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransNotificationController extends Controller
{
    /** Webhook: only the order_id is read; the real status is fetched from Midtrans. */
    public function handle(Request $request, PaymentService $payments): JsonResponse
    {
        $payment = Payment::where('midtrans_order_id', $request->input('order_id'))->first();

        if ($payment) {
            $payments->syncStatus($payment);
        }

        return response()->json(['ok' => true]);
    }
}
