<?php

namespace App\Listeners;

use App\Events\ReservationCreated;
use App\Models\ReservationLog;

class LogReservationCreated
{
    public function handle(ReservationCreated $event): void
    {
        ReservationLog::create([
            'reservation_id' => $event->reservation->id,
            'action' => "created",
            'notes' => "Reservation created"
        ]);
    }
}
