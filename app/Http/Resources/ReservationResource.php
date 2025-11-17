<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'        => $this->id,
            'room_id'   => $this->room_id,
            'user_id'   => $this->user_id,
            'start_at'  => $this->start_at,
            'end_at'    => $this->end_at,
            'status'    => $this->status,
            'title'     => $this->title,
            'notes'     => $this->notes,
            'created_at'=> $this->created_at,
            'updated_at'=> $this->updated_at,
            'user'      => new UserResource($this->whenLoaded('user')),
            'room'      => new RoomResource($this->whenLoaded('room')),
            'logs'      => ReservationLogResource::collection($this->whenLoaded('logs')),
            'usage_report' => new UsageReportResource($this->whenLoaded('usageReport')),
        ];
    }
}
