<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Rental extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'application_id',
        'payment_id',
        'room_id',
        'user_id',
        'contract_number',
        'start_date',
        'end_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public static function generateContractNumber(): string
    {
        $prefix = 'KTR-'.now()->format('Ymd').'-';

        do {
            $candidate = $prefix.Str::upper(Str::random(4));
        } while (self::where('contract_number', $candidate)->exists());

        return $candidate;
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(RoomApplication::class, 'application_id');
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'payment_id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class, 'rental_id');
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'rental_id');
    }
}
