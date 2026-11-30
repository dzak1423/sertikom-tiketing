<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Workshop;
use App\Services\PaymentService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $registrations = $request->user()
            ->registrations()
            ->with(['workshop', 'payment'])
            ->latest()
            ->get();

        return view('registrations.index', compact('registrations'));
    }

    public function store(Workshop $workshop, PaymentService $payments, Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isCommittee()) {
            return back()->withErrors(['registration' => 'Akun panitia tidak dapat mendaftar workshop.']);
        }

        try {
            $registration = DB::transaction(function () use ($workshop, $user) {
                $locked = Workshop::lockForUpdate()->findOrFail($workshop->id);

                $alreadyRegistered = Registration::where('user_id', $user->id)
                    ->where('workshop_id', $locked->id)
                    ->exists();

                if ($alreadyRegistered) {
                    throw new \DomainException('Kamu sudah terdaftar di workshop ini.');
                }

                if ($locked->registrations()->count() >= $locked->quota) {
                    throw new \DomainException('Kuota workshop sudah penuh.');
                }

                return Registration::create([
                    'user_id' => $user->id,
                    'workshop_id' => $locked->id,
                    'status' => 'pending',
                ]);
            });
        } catch (\DomainException $e) {
            return back()->withErrors(['registration' => $e->getMessage()]);
        } catch (UniqueConstraintViolationException) {
            return back()->withErrors(['registration' => 'Kamu sudah terdaftar di workshop ini.']);
        }

        if ($workshop->price === 0) {
            $payments->issueTicket($registration);

            return redirect()->route('registrations.ticket', $registration)
                ->with('success', 'Pendaftaran berhasil. Tiketmu sudah terbit.');
        }

        return redirect()->route('payments.show', $registration)
            ->with('success', 'Pendaftaran berhasil. Silakan selesaikan pembayaran.');
    }

    public function ticket(Registration $registration): View|RedirectResponse
    {
        Gate::authorize('view', $registration);

        if (! $registration->isPaid()) {
            return redirect()->route('payments.show', $registration)
                ->withErrors(['payment' => 'Tiket baru tersedia setelah pembayaran lunas.']);
        }

        $registration->load(['workshop', 'user']);

        return view('registrations.ticket', compact('registration'));
    }
}