<?php

namespace App\Http\Controllers\Committee;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\Workshop;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'workshops' => Workshop::count(),
            'registrations' => Registration::count(),
            'paid' => Registration::where('status', 'paid')->count(),
            'revenue' => Payment::where('status', 'paid')->sum('amount'),
        ];

        $latest = Registration::with(['user', 'workshop'])
            ->latest()
            ->take(10)
            ->get();

        return view('committee.dashboard', compact('stats', 'latest'));
    }
}