<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RoomResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => (int) $this->id,
            'building' => $this->whenLoaded('building', function () {
                return [
                    'id'   => (int) $this->building->id,
                    'name' => $this->building->name,
                    'code' => $this->building->code,
                ];
            }),

            'name' => $this->name,
            'code' => $this->code,
            'capacity' => isset($this->capacity) ? (int) $this->capacity : null,
            'facilities' => $this->facilities ?? [],
            'description' => $this->description,
            'image_url' => $this->image ? url('storage/' . $this->image) : null,
            'is_active' => (bool) $this->is_active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
