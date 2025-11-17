<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UsageReport extends Model
{
    use HasFactory;
    protected $fillable = [
        'reservation_id',
        'before_photo_path',
        'after_photo_path',
        'notes',
        'status',
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function room()
    {
        return $this->hasOneThrough(Room::class, Reservation::class, 'id', 'id', 'reservation_id', 'room_id');
    }

}
