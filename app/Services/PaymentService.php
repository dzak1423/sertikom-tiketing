<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Registration;
use Illuminate\Support\Str;

class PaymentService
{
    public function createOrReuse(Registration $registration): Payment
    {
        return $registration->payment()->firstOrCreate(
            [],
            [
                'midtrans_order_id' => 'WRK-' . $registration->id . '-' . Str::upper(Str::random(8)),
                'amount' => $registration->workshop->price,
                'status' => Payment::STATUS_PENDING,
            ],
        );
    }

    public function syncStatus(Payment $payment): Payment
    {
        return $payment;
    }

    public function issueTicket(Registration $registration): Registration
    {
        $registration->update([
            'status' => 'paid',
            'ticket_code' => 'TKT-' . strtoupper(Str::random(10)),
        ]);

        return $registration;
    }
}
