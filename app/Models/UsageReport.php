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
        return $this->hasOneThrough(
            Room::class,          // model akhir
            Reservation::class,   // model perantara
            'id',                 // foreign key di reservations (pk reservations)
            'id',                 // foreign key di rooms (pk rooms)
            'reservation_id',     // fk di usage_reports → reservations.id
            'room_id'             // fk di reservations → rooms.id
        );
    }


}
