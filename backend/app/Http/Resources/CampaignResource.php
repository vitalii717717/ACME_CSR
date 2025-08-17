<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CampaignResource extends JsonResource
{
    /** @mixin \App\Models\Campaign */
    public function toArray($request): array
    {
        $raised = (float) $this->donations()->where('status','succeeded')->sum('amount');
        $daysLeft = $this->ends_at ? now()->diffInDays($this->ends_at, false) : null;

        return [
            'id' => (string) $this->id,
            'title' => $this->title,
            'summary' => $this->summary,
            'description' => $this->description,
            'category' => $this->category,
            'department' => $this->department,
            'image' => $this->image_url,
            'media' => $this->media ?? [],
            'goal' => (float) ($this->goal_amount ?? 0),
            'raised' => $raised,
            'match' => (int) ($this->match_percentage ?? 0),
            'daysLeft' => $daysLeft,
            'status' => $this->status,
            'createdAt' => optional($this->created_at)->toDateString(),
            'deadline' => optional($this->ends_at)->toDateString(),
            'ownerId' => (string) $this->owner_id,
            'ownerName' => optional($this->owner)->name,
            'deletedAt' => optional($this->deleted_at)->toDateString(),
        ];
    }
}
