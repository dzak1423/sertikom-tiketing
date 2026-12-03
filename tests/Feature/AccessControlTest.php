<?php

use App\Models\User;
use Tests\Support\Make;

it('mengarahkan tamu ke login saat membuka halaman pelanggan', function () {
    $this->get('/orders')->assertRedirect('/login');
});

it('menolak pelanggan membuka halaman admin', function () {
    $this->actingAs(Make::user())->get('/admin')->assertForbidden();
    $this->actingAs(Make::user())->get('/admin/products')->assertForbidden();
});

it('mengizinkan admin membuka halaman admin', function () {
    $this->actingAs(Make::user(User::ROLE_ADMIN))->get('/admin')->assertOk();
});

it('menolak pelanggan melihat pesanan milik orang lain', function () {
    $owner = Make::user();
    $order = Make::order($owner, Make::ticket());

    $this->actingAs(Make::user())->get("/orders/{$order->id}")->assertForbidden();
    $this->actingAs($owner)->get("/orders/{$order->id}")->assertOk();
});

it('menolak pelanggan membayar pesanan milik orang lain', function () {
    $order = Make::order(Make::user(), Make::ticket());

    $this->actingAs(Make::user())->post("/orders/{$order->id}/pay")->assertForbidden();
});

it('menolak pelanggan membuka e-ticket milik orang lain', function () {
    $order = Make::order(Make::user(), Make::ticket());

    $this->actingAs(Make::user())->get("/orders/{$order->id}/ticket")->assertForbidden();
});

it('menolak admin memakai halaman pemesanan pelanggan', function () {
    $this->actingAs(Make::user(User::ROLE_ADMIN))->get('/orders')->assertForbidden();
});

it('menampilkan katalog tanpa login', function () {
    Make::ticket();

    $this->get('/')->assertOk();
});
