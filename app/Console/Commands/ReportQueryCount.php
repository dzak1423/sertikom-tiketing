<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Bukti perbandingan jumlah kueri sebelum dan sesudah eager loading
 * untuk laporan pengujian. Hanya membaca data, tidak mengubah apa pun.
 */
class ReportQueryCount extends Command
{
    protected $signature = 'report:query-count {--limit=10 : Jumlah pesanan yang diuji}';

    protected $description = 'Bandingkan jumlah kueri riwayat pesanan: lazy loading vs eager loading';

    public function handle(): int
    {
        $limit = (int) $this->option('limit');

        // Sebelum optimasi: relasi dimuat satu per satu saat dipakai (N+1)
        $before = $this->count(function () use ($limit) {
            foreach (Order::latest()->take($limit)->get() as $order) {
                foreach ($order->items as $item) {
                    $item->product?->name;
                }
                $order->payments->count();
            }
        });

        // Sesudah optimasi: relasi dimuat sekaligus dengan with()
        $after = $this->count(function () use ($limit) {
            foreach (Order::with(['items.product', 'payments'])->latest()->take($limit)->get() as $order) {
                foreach ($order->items as $item) {
                    $item->product?->name;
                }
                $order->payments->count();
            }
        });

        $this->table(
            ['Skenario', 'Jumlah kueri'],
            [
                ["Sebelum (lazy loading, {$limit} pesanan)", $before],
                ["Sesudah (eager loading, {$limit} pesanan)", $after],
            ]
        );

        return self::SUCCESS;
    }

    private function count(callable $callback): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $callback();
        $total = count(DB::getQueryLog());
        DB::disableQueryLog();

        return $total;
    }
}
