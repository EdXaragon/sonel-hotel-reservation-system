<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reservation extends Model
{
    protected $fillable = [
        'booking_reference',
        'guest_id',
        'room_id',
        'created_by',
        'check_in',
        'check_out',
        'guest_count',
        'has_aircon',
        'nightly_rate',
        'total_amount',
        'booking_source',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'has_aircon' => 'boolean',
            'nightly_rate' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function billing(): HasOne
    {
        return $this->hasOne(Billing::class);
    }

    public function cancellations(): HasMany
    {
        return $this->hasMany(ReservationCancellation::class);
    }
}