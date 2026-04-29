<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StudySessionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'subject_id' => $this->subject_id,
            'started_at' => $this->started_at?->toIso8601String(),
            'duration_seconds' => $this->duration_seconds,
            'duration_hours' => $this->duration_hours,
            'duration_minutes' => $this->duration_minutes,
            'notes' => $this->notes,
            'subject' => SubjectResource::make($this->whenLoaded('subject')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
