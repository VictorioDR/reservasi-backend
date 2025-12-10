<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    public function toArray($request)
    {
        $format = function ($dt) {
            if ($dt instanceof \DateTimeInterface) {
                return $dt->format(DATE_ATOM);
            }
            return $dt;
        };

        return [
            'id'        => isset($this->id) ? (int) $this->id : null,
            'room_id'   => isset($this->room_id) ? (int) $this->room_id : null,
            'user_id'   => isset($this->user_id) ? (int) $this->user_id : null,
            'start_at'  => $format($this->start_at),
            'end_at'    => $format($this->end_at),
            'status'    => $this->status,
            'title'     => $this->title,
            'notes'     => $this->notes,
            'created_at'=> $format($this->created_at),
            'updated_at'=> $format($this->updated_at),

            // nested resources: hanya dibungkus ketika sudah eager-loaded
            'user' => $this->whenLoaded('user', fn() => new UserResource($this->user)),
            'room' => $this->whenLoaded('room', fn() => new RoomResource($this->room)),
            'logs' => $this->whenLoaded('logs', fn() => ReservationLogResource::collection($this->logs)),
            'usage_report' => $this->whenLoaded('usageReport', fn() => new UsageReportResource($this->usageReport)),
        ];
    }
}
