@props(['status'])

@php
    $map = [
        'pending_review'  => ['Menunggu persetujuan', 'bg-yellow-100 text-yellow-800'],
        'pending_payment' => ['Menunggu pembayaran', 'bg-blue-100 text-blue-800'],
        'paid'            => ['Lunas', 'bg-green-100 text-green-800'],
        'completed'       => ['Selesai', 'bg-gray-100 text-gray-800'],
        'rejected'        => ['Ditolak', 'bg-red-100 text-red-800'],
        'expired'         => ['Kedaluwarsa', 'bg-gray-100 text-gray-800'],
        'cancelled'       => ['Dibatalkan', 'bg-gray-100 text-gray-800'],
        'pending'         => ['Menunggu', 'bg-yellow-100 text-yellow-800'],
        'approved'        => ['Disetujui', 'bg-green-100 text-green-800'],
        'failed'          => ['Gagal', 'bg-red-100 text-red-800'],
        'valid'           => ['Valid', 'bg-green-100 text-green-800'],
    ];
    [$label, $classes] = $map[$status] ?? [ucfirst((string) $status), 'bg-gray-100 text-gray-800'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-block rounded-full px-3 py-1 text-xs font-medium ' . $classes]) }}>{{ $label }}</span>
