<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NewsResource extends JsonResource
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
            "userId" => $this->userId,
            "title" => $this->title,
            "content" => $this->content,
            "image" => $this->image,
            "status" => $this->status,
            "priority" => $this->priority,
            "createdAt" => $this->created_at,
            "updatedAt" => $this->updated_at,
            'user' => new UserResource($this->whenLoaded('user')),
        ];
    }
}
