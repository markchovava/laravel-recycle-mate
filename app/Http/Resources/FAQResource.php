<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FAQResource extends JsonResource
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
            "question" => $this->question,
            "answer" => $this->answer,
            "createdAt" => $this->created_at,
            "updatedAt" => $this->updated_at,
            'user' => new UserResource($this->whenLoaded('user')),
        ];
    }
}
