<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class GoalResource extends JsonResource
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
            'title' => $this->title,
            'target_value' => $this->target_value,
            'current_value' => $this->current_value,
            'target_date' => $this->target_date?->toDateString(),
            'completed_at' => $this->completed_at?->toIso8601String(),
            'subject' => SubjectResource::make($this->whenLoaded('subject')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
