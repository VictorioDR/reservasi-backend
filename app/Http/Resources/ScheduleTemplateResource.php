<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ScheduleTemplateResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'         => (int) $this->id,
            'room_id'    => (int) $this->room_id,
            'weekday'    => (int) $this->weekday,
            'start_time' => $this->start_time,
            'end_time'   => $this->end_time,
            'label'      => $this->label,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
