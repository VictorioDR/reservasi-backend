<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BuildingResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'    => (int) $this->id,
            'name'  => $this->name,
            'code'  => $this->code,
            'address' => $this->address,
            'contact_phone' => $this->contact_phone,
            'notes' => $this->notes,
            'image_url' => $this->image ? asset('storage/' . $this->image) : null,
            'rooms' => RoomResource::collection($this->whenLoaded('rooms')),
        ];
    }
}

