<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ETicketController extends Controller
{
    public function show(Order $order): View|RedirectResponse
    {
        Gate::authorize('view', $order);

        $order->load(['eTickets', 'items.product', 'user']);

        if ($order->eTickets->isEmpty()) {
            return redirect()->route('orders.show', $order)
                ->with('error', 'E-ticket baru tersedia setelah pembayaran lunas.');
        }

        return view('tickets.show', compact('order'));
    }
}
