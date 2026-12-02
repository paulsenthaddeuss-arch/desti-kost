<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    public const STATUS_TERSEDIA = 'tersedia';
    public const STATUS_TERISI = 'terisi';
    public const STATUS_MAINTENANCE = 'maintenance';

    protected $fillable = [
        'kos_id',
        'room_number',
        'type',
        'price',
        'status',
        'description',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    public function kos(): BelongsTo
    {
        return $this->belongsTo(Kos::class, 'kos_id');
    }

    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class, 'facility_room', 'room_id', 'facility_id')->withTimestamps();
    }

    public function applications(): HasMany
    {
        return $this->hasMany(RoomApplication::class, 'room_id');
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'room_id');
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'room_id');
    }

    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_TERSEDIA;
    }
}
