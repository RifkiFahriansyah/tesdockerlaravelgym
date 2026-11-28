<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MemberApplication extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const MEMBERSHIP_INACTIVE = 'inactive';
    public const MEMBERSHIP_ACTIVE = 'active';

    public const PACKAGES = [
        'Bulanan' => [
            'price' => 250000,
            'duration_months' => 1,
            'description' => 'Akses penuh area beban, kardio, dan loker selama 1 bulan.',
        ],
        'Triwulan' => [
            'price' => 675000,
            'duration_months' => 3,
            'description' => 'Hemat 10% dengan 1 sesi konsultasi kebugaran awal selama 3 bulan.',
        ],
        'Tahunan' => [
            'price' => 2400000,
            'duration_months' => 12,
            'description' => 'Akses prioritas kelas grup dan evaluasi komposisi tubuh selama 12 bulan.',
        ],
    ];

    protected $fillable = [
        'user_id',
        'package_name',
        'package_price',
        'phone',
        'birth_date',
        'address',
        'emergency_contact',
        'fitness_goal',
        'status',
        'membership_status',
        'membership_started_at',
        'membership_expires_at',
        'rejection_reason',
        'reviewed_at',
        'reviewed_by',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'membership_started_at' => 'datetime',
            'membership_expires_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'Pengajuan Disetujui',
            self::STATUS_REJECTED => 'Pengajuan Ditolak',
            default => 'Menunggu Verifikasi',
        };
    }

    public function membershipStatusLabel(): string
    {
        return $this->membership_status === self::MEMBERSHIP_ACTIVE
            ? 'Keanggotaan Aktif'
            : 'Belum Aktif';
    }
}
