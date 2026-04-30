<?php

namespace App\Http\Resources;

use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
          "name" => $this->name,
          "status" => $this->status,
          "budget" => $this->budget,
          "start_date" => $this->start_date,
          "end_date" => $this->end_date,
          "manager" => $this->manager ? new UserResource($this->manager) : null,
        ];
    }
}
