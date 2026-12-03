<?php

use App\Models\Order;
use App\Models\SchoolSubmission;
use Tests\Support\Make;

it('menghitung total tiket umum di server dan mengabaikan total dari form', function () {
    $user = Make::user();
    $ticket = Make::ticket(35000);

    $this->actingAs($user)->post('/orders', [
        'product_id' => $ticket->id,
        'visit_date' => now()->addDay()->toDateString(),
        'quantity' => 3,
        'total_amount' => 1, // upaya memanipulasi harga
        'unit_price' => 1,
    ])->assertRedirect();

    $order = Order::firstOrFail();
    expect((float) $order->total_amount)->toBe(105000.0)
        ->and($order->status)->toBe(Order::STATUS_PENDING_PAYMENT)
        ->and((float) $order->items->first()->unit_price)->toBe(35000.0);
});

it('menolak tanggal kunjungan yang sudah lewat', function () {
    $this->actingAs(Make::user())->post('/orders', [
        'product_id' => Make::ticket()->id,
        'visit_date' => now()->subDay()->toDateString(),
        'quantity' => 1,
    ])->assertSessionHasErrors('visit_date');

    expect(Order::count())->toBe(0);
});

it('menolak jumlah tiket nol atau di atas batas', function () {
    $ticket = Make::ticket();
    $date = now()->addDay()->toDateString();

    $this->actingAs(Make::user())->post('/orders', ['product_id' => $ticket->id, 'visit_date' => $date, 'quantity' => 0])
        ->assertSessionHasErrors('quantity');
    $this->actingAs(Make::user())->post('/orders', ['product_id' => $ticket->id, 'visit_date' => $date, 'quantity' => 51])
        ->assertSessionHasErrors('quantity');
});

it('menolak produk tiket yang nonaktif', function () {
    $ticket = Make::ticket();
    $ticket->update(['is_active' => false]);

    $this->actingAs(Make::user())->post('/orders', [
        'product_id' => $ticket->id,
        'visit_date' => now()->addDay()->toDateString(),
        'quantity' => 1,
    ])->assertNotFound();
});

it('menghitung total paket sekolah di server', function () {
    $package = Make::package(55000, 40);

    $this->actingAs(Make::user())->post('/school-submissions', [
        'product_id' => $package->id,
        'school_name' => 'SDN 1 Rumpin',
        'pic_name' => 'Bu Rina',
        'pic_phone' => '081234567890',
        'participant_count' => 50,
        'visit_date' => now()->addDays(7)->toDateString(),
    ])->assertRedirect();

    $order = Order::firstOrFail();
    expect((float) $order->total_amount)->toBe(2750000.0)
        ->and($order->status)->toBe(Order::STATUS_PENDING_REVIEW)
        ->and($order->schoolSubmission->review_status)->toBe(SchoolSubmission::STATUS_PENDING);
});

it('menolak pengajuan sekolah di bawah minimal peserta', function () {
    $package = Make::package(55000, 40);

    $this->actingAs(Make::user())->post('/school-submissions', [
        'product_id' => $package->id,
        'school_name' => 'SDN 1 Rumpin',
        'pic_name' => 'Bu Rina',
        'pic_phone' => '081234567890',
        'participant_count' => 10,
        'visit_date' => now()->addDays(7)->toDateString(),
    ])->assertSessionHasErrors('participant_count');

    expect(Order::count())->toBe(0);
});

it('menolak nomor telepon penanggung jawab yang tidak valid', function () {
    $this->actingAs(Make::user())->post('/school-submissions', [
        'product_id' => Make::package()->id,
        'school_name' => 'SDN 1 Rumpin',
        'pic_name' => 'Bu Rina',
        'pic_phone' => 'abc',
        'participant_count' => 50,
        'visit_date' => now()->addDays(7)->toDateString(),
    ])->assertSessionHasErrors('pic_phone');
});
