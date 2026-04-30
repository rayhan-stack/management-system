<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use App\Http\Resources\MilestoneResource;
use Illuminate\Http\Resources\Json\JsonResource;

class MilestoneResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
           "id" => $this->id,
            "title" => $this->title,
            "description" => $this->description,
            "status" => $this->status,
            "parent" => $this->parent_id,
            "children" => MilestoneResource::collection($this->whenLoaded("children")),
            "period" => [
                "start" => $this->start_date,
                "end" => $this->end_date,
                "is_overdue" => $this->end_date < now() && $this->status !== "completed",
            ],
            "project" => [
               "id" => $this->project_id,
               "name" => $this->project->name,
            ],
        ];
    }
}
