<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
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
            "name" => $this->name,
            "title" => $this->title,
            "message" => $this->message,
            "email" => $this->email,
            "status" => $this->status,
            "createdAt" => $this->created_at,
            "updatedAt" => $this->updated_at,
            'user' => new UserResource($this->whenLoaded('user')),
        ];
    }
}
