<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     * 
     * 
     *
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'isAdmin' => $this->isAdmin,
            'roleLevel' => $this->roleLevel,
            'code' => $this->code,
            'password' => $this->password,
            'createdAt' => $this->created_at->format('d F Y'),
            'updatedAt' => $this->updated_at->format('d F Y'),
        ];
    }
}
