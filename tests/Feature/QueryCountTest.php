<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\Support\Make;

function queriesFor(User $user, string $url, $test): int
{
    DB::flushQueryLog();
    DB::enableQueryLog();
    $test->actingAs($user)->get($url)->assertOk();
    $count = count(DB::getQueryLog());
    DB::disableQueryLog();

    return $count;
}

it('riwayat pesanan memakai jumlah kueri yang sama berapa pun banyak pesanan', function () {
    $user = Make::user();
    $ticket = Make::ticket();

    Make::order($user, $ticket);
    $small = queriesFor($user, '/orders', $this);

    foreach (range(1, 8) as $i) {
        Make::order($user, $ticket);
    }
    $large = queriesFor($user, '/orders', $this);

    expect($large)->toBe($small);
});

it('daftar pesanan admin memakai jumlah kueri yang sama berapa pun banyak pesanan', function () {
    $admin = Make::user(User::ROLE_ADMIN);
    $customer = Make::user();
    $ticket = Make::ticket();

    Make::order($customer, $ticket);
    $small = queriesFor($admin, '/admin/orders', $this);

    foreach (range(1, 8) as $i) {
        Make::order(Make::user(), $ticket);
    }
    $large = queriesFor($admin, '/admin/orders', $this);

    expect($large)->toBe($small);
});
