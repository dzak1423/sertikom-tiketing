<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ETicket extends Model
{
    protected $table = 'e_tickets';

    public const STATUS_VALID = 'valid';
    public const STATUS_USED = 'used';
    public const STATUS_VOID = 'void';

    protected $fillable = ['order_id', 'ticket_code', 'status', 'issued_at', 'used_at'];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
            'used_at' => 'datetime',
        ];
    }

    public static function generateCode(): string
    {
        return 'ET-' . strtoupper(Str::random(10));
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
