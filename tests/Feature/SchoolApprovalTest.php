<?php

use App\Models\Order;
use App\Models\SchoolSubmission;
use App\Models\User;
use Tests\Support\Make;

function pendingSubmission(): SchoolSubmission
{
    $customer = Make::user();
    $order = Make::order($customer, Make::package(55000, 40), 50, Order::STATUS_PENDING_REVIEW);
    $order->update(['order_type' => Order::TYPE_SCHOOL, 'expires_at' => null]);

    return SchoolSubmission::create([
        'order_id' => $order->id,
        'school_name' => 'SDN 1 Rumpin',
        'pic_name' => 'Bu Rina',
        'pic_phone' => '081234567890',
        'participant_count' => 50,
        'review_status' => SchoolSubmission::STATUS_PENDING,
    ]);
}

it('tidak bisa dibayar sebelum disetujui admin', function () {
    $submission = pendingSubmission();
    $order = $submission->order;

    $this->actingAs($order->user)->post("/orders/{$order->id}/pay")->assertForbidden();
});

it('admin menyetujui pengajuan sehingga pesanan bisa dibayar', function () {
    $submission = pendingSubmission();
    $admin = Make::user(User::ROLE_ADMIN);

    $this->actingAs($admin)->patch("/admin/school-submissions/{$submission->id}/approve")
        ->assertRedirect();

    $order = $submission->order->fresh();
    expect($submission->fresh()->review_status)->toBe(SchoolSubmission::STATUS_APPROVED)
        ->and($order->status)->toBe(Order::STATUS_PENDING_PAYMENT)
        ->and($order->isPayable())->toBeTrue();
});

it('admin wajib mengisi alasan saat menolak', function () {
    $submission = pendingSubmission();
    $admin = Make::user(User::ROLE_ADMIN);

    $this->actingAs($admin)->patch("/admin/school-submissions/{$submission->id}/reject", [])
        ->assertSessionHasErrors('review_note');

    expect($submission->fresh()->review_status)->toBe(SchoolSubmission::STATUS_PENDING);
});

it('admin menolak pengajuan dengan alasan dan pesanan menjadi ditolak', function () {
    $submission = pendingSubmission();
    $admin = Make::user(User::ROLE_ADMIN);

    $this->actingAs($admin)->patch("/admin/school-submissions/{$submission->id}/reject", [
        'review_note' => 'Kuota tanggal tersebut penuh.',
    ])->assertRedirect();

    expect($submission->fresh()->review_status)->toBe(SchoolSubmission::STATUS_REJECTED)
        ->and($submission->order->fresh()->status)->toBe(Order::STATUS_REJECTED);
});

it('menolak pelanggan menyetujui pengajuan sendiri', function () {
    $submission = pendingSubmission();

    $this->actingAs($submission->order->user)
        ->patch("/admin/school-submissions/{$submission->id}/approve")
        ->assertForbidden();

    expect($submission->fresh()->review_status)->toBe(SchoolSubmission::STATUS_PENDING);
});

it('pengajuan yang sudah diproses tidak bisa diproses ulang', function () {
    $submission = pendingSubmission();
    $admin = Make::user(User::ROLE_ADMIN);

    $this->actingAs($admin)->patch("/admin/school-submissions/{$submission->id}/approve");
    $this->actingAs($admin)->patch("/admin/school-submissions/{$submission->id}/reject", ['review_note' => 'x'])
        ->assertSessionHas('error');

    expect($submission->fresh()->review_status)->toBe(SchoolSubmission::STATUS_APPROVED);
});
