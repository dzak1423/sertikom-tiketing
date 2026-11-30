<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Order extends Model
{
    public const TYPE_GENERAL = 'general';
    public const TYPE_SCHOOL = 'school';

    // Tiket umum   : pending_payment -> paid -> completed
    // Paket sekolah: pending_review -> pending_payment (disetujui) | rejected -> paid -> completed
    public const STATUS_PENDING_REVIEW = 'pending_review';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_PENDING_PAYMENT = 'pending_payment';
    public const STATUS_PAID = 'paid';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'order_code', 'user_id', 'order_type', 'visit_date',
        'total_amount', 'status', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'total_amount' => 'decimal:2',
            'expires_at' => 'datetime',
        ];
    }

    public static function generateCode(): string
    {
        return 'NP-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));
    }

    public function isSchool(): bool
    {
        return $this->order_type === self::TYPE_SCHOOL;
    }

    public function isPayable(): bool
    {
        return $this->status === self::STATUS_PENDING_PAYMENT
            && (! $this->expires_at || $this->expires_at->isFuture());
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function schoolSubmission(): HasOne
    {
        return $this->hasOne(SchoolSubmission::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function eTickets(): HasMany
    {
        return $this->hasMany(ETicket::class);
    }
}
