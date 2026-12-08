<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResearchItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id, 'title' => $this->title, 'description' => $this->description,
            'type' => $this->type, 'status' => $this->status, 'priority' => $this->priority,
            'due_date' => $this->due_date?->toDateString(), 'blocked_reason' => $this->blocked_reason,
            'researcher' => new UserResource($this->whenLoaded('researcher')),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'papers' => PaperResource::collection($this->whenLoaded('papers')),
            'progress_logs' => $this->whenLoaded('progressLogs'),
        ];
    }
}
