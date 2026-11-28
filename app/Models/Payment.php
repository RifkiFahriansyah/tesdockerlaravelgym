<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const METHODS = [
        'Transfer BCA',
        'Transfer Mandiri',
        'QRIS ApexFit',
    ];

    protected $fillable = [
        'member_application_id',
        'user_id',
        'amount',
        'payment_method',
        'payment_date',
        'sender_name',
        'proof_path',
        'notes',
        'status',
        'rejection_reason',
        'reviewed_at',
        'reviewed_by',
    ];

    protected function casts(): array
    {
        return [
            'payment_date' => 'date',
            'reviewed_at' => 'datetime',
        ];
    }

    public function memberApplication(): BelongsTo
    {
        return $this->belongsTo(MemberApplication::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'Pembayaran Diterima',
            self::STATUS_REJECTED => 'Pembayaran Ditolak',
            default => 'Menunggu Verifikasi Pembayaran',
        };
    }
}
