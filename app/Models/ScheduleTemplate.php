<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleTemplate extends Model
{
    use HasFactory;
    protected $fillable = [
        'room_id',
        'weekday',
        'start_time',
        'end_time',
        'label',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
