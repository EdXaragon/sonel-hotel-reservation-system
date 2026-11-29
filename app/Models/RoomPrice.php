<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomPrice extends Model
{
    protected $fillable = [
        'room_type_id',
        'has_aircon',
        'nightly_rate',
    ];

    protected function casts(): array
    {
        return [
            'has_aircon' => 'boolean',
            'nightly_rate' => 'decimal:2',
        ];
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }
}
