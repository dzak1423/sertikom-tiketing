<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\SchoolSubmission;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'products' => Product::count(),
            'orders' => Order::count(),
            'paid' => Order::whereIn('status', [Order::STATUS_PAID, Order::STATUS_COMPLETED])->count(),
            'pending_submissions' => SchoolSubmission::where('review_status', SchoolSubmission::STATUS_PENDING)->count(),
            'revenue' => Payment::where('status', Payment::STATUS_PAID)->sum('amount'),
        ];

        $latest = Order::with(['user', 'payments'])   // eager loading (N+1 fix)
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'latest'));
    }
}
