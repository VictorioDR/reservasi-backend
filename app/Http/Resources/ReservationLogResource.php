<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReservationLogResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'             => $this->id,
            'reservation_id' => $this->reservation_id,
            'actor_id'       => $this->actor_id,
            'action'         => $this->action,
            'notes'          => $this->notes,
            'created_at'     => $this->created_at,
            'updated_at'     => $this->updated_at,
            'reservation' => new ReservationResource($this->whenLoaded('reservation')),
            'actor'       => new UserResource($this->whenLoaded('actor')),
        ];
    }
}

