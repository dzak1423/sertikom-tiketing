<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Console\Command;

class ExpireOrders extends Command
{
    protected $signature = 'orders:expire';

    protected $description = 'Tandai pesanan yang lewat batas bayar sebagai kedaluwarsa';

    public function handle(): int
    {
        $count = 0;

        Order::where('status', Order::STATUS_PENDING_PAYMENT)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->each(function (Order $order) use (&$count) {
                $order->update(['status' => Order::STATUS_EXPIRED]);
                $order->payments()
                    ->where('status', Payment::STATUS_PENDING)
                    ->update(['status' => Payment::STATUS_EXPIRED]);
                $count++;
            });

        $this->info("{$count} pesanan ditandai kedaluwarsa.");

        return self::SUCCESS;
    }
}
