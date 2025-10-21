<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecycleCenterResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     *
     */


    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id, 
            'userId' => $this->userId, 
            'name' => $this->name, 
            'address' => $this->address, 
            'phone' => $this->phone, 
            'email' => $this->email, 
            'description' => $this->description, 
            'postalCode' => $this->postalCode,
            'city' => $this->city, 
            'province' => $this->province, 
            'latitude' => $this->latitude, 
            'longitude' => $this->longitude, 
            'weekdayOpenTime' => $this->weekdayOpenTime, 
            'weekdayCloseTime' => $this->weekdayCloseTime, 
            'weekendOpenTime' => $this->weekendOpenTime, 
            'weekendCloseTime' => $this->weekendCloseTime, 
            'holidayOpenTime' => $this->holidayOpenTime, 
            'holidayCloseTime' => $this->holidayCloseTime, 
            'image'=> $this->image,
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at, 
            'user' => new UserResource($this->whenLoaded('user')),
        ];
    }
}
