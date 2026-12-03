<?php

use App\Models\ETicket;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use Tests\Support\Make;

/**
 * Panggilan ke Midtrans tidak bisa dites offline, jadi yang dites di sini adalah
 * keputusan sesudah Midtrans menyatakan lunas: pesanan dan e-ticket diterbitkan
 * tepat satu kali. Bukti transaksi Sandbox sungguhan dikumpulkan manual untuk laporan.
 */
function pendingPayment(): Payment
{
    $order = Make::order(Make::user(), Make::ticket(35000), 2);

    return Payment::create([
        'order_id' => $order->id,
        'midtrans_order_id' => $order->order_code . '-1',
        'amount' => 70000,
        'status' => Payment::STATUS_PENDING,
    ]);
}

function callMarkPaid(Payment $payment): void
{
    $method = new ReflectionMethod(PaymentService::class, 'markPaid');
    $method->invoke(new PaymentService(), $payment);
}

it('menerbitkan e-ticket dan mengubah status pesanan saat pembayaran terverifikasi', function () {
    $payment = pendingPayment();

    callMarkPaid($payment);

    expect($payment->fresh()->status)->toBe(Payment::STATUS_PAID)
        ->and($payment->order->fresh()->status)->toBe(Order::STATUS_PAID)
        ->and(ETicket::where('order_id', $payment->order_id)->count())->toBe(1);
});

it('tidak menerbitkan e-ticket ganda jika webhook dan cek manual datang bersamaan', function () {
    $payment = pendingPayment();

    callMarkPaid($payment);
    callMarkPaid($payment->fresh());

    expect(ETicket::where('order_id', $payment->order_id)->count())->toBe(1);
});

it('tidak ada e-ticket sebelum pembayaran lunas', function () {
    $order = Make::order(Make::user(), Make::ticket());

    $this->actingAs($order->user)->get("/orders/{$order->id}/ticket")
        ->assertRedirect("/orders/{$order->id}");

    expect(ETicket::count())->toBe(0);
});

it('pemilik pesanan bisa membuka e-ticket setelah lunas', function () {
    $payment = pendingPayment();
    callMarkPaid($payment);
    $order = $payment->order;

    $this->actingAs($order->user)->get("/orders/{$order->id}/ticket")->assertOk();
});

it('webhook dengan order_id asing dijawab tanpa mengubah data', function () {
    $this->postJson('/midtrans/notification', [
        'order_id' => 'TIDAK-ADA-1',
        'transaction_status' => 'settlement',
    ])->assertOk();

    expect(ETicket::count())->toBe(0);
});

it('pesanan kedaluwarsa tidak bisa dibayar', function () {
    $order = Make::order(Make::user(), Make::ticket());
    $order->update(['expires_at' => now()->subMinute()]);

    $this->actingAs($order->user)->post("/orders/{$order->id}/pay")->assertForbidden();
});

it('perintah orders:expire menandai pesanan lewat batas sebagai kedaluwarsa', function () {
    $late = Make::order(Make::user(), Make::ticket());
    $late->update(['expires_at' => now()->subHour()]);
    $fresh = Make::order(Make::user(), Make::ticket());

    $this->artisan('orders:expire')->assertSuccessful();

    expect($late->fresh()->status)->toBe(Order::STATUS_EXPIRED)
        ->and($fresh->fresh()->status)->toBe(Order::STATUS_PENDING_PAYMENT);
});
