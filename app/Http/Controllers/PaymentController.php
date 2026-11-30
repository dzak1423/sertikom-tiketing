<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Registration;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $payments)
    {
    }

    public function show(Registration $registration): View|RedirectResponse
    {
        Gate::authorize('view', $registration);

        if ($registration->isPaid()) {
            return redirect()->route('registrations.ticket', $registration);
        }

        $payment = $this->payments->createOrReuse($registration);
        $registration->load('workshop');

        return view('payments.show', [
            'registration' => $registration,
            'payment' => $payment,
            'clientKey' => config('midtrans.client_key'),
        ]);
    }

    public function check(Registration $registration): RedirectResponse
    {
        Gate::authorize('view', $registration);

        $payment = $registration->payment;

        if (! $payment) {
            return redirect()->route('payments.show', $registration);
        }

        $payment = $this->payments->syncStatus($payment);

        if ($payment->status === 'paid') {
            return redirect()->route('registrations.ticket', $registration)
                ->with('success', 'Pembayaran lunas. Ini tiketmu.');
        }

        return redirect()->route('payments.show', $registration)
            ->with('info', 'Status pembayaran: ' . $payment->status . '.');
    }

    public function notification(Request $request): JsonResponse
    {
        $payment = Payment::where('order_id', $request->input('order_id'))->first();

        if ($payment) {
            $this->payments->syncStatus($payment);
        }

        return response()->json(['ok' => true]);
    }
}