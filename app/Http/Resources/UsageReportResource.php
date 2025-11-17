<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UsageReportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reservation_id' => $this->reservation_id,
            'before_photo_path' => $this->before_photo_path
                ? asset('storage/' . $this->before_photo_path)
                : null,
            'after_photo_path' => $this->after_photo_path
                ? asset('storage/' . $this->after_photo_path)
                : null,
            'notes' => $this->notes,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
