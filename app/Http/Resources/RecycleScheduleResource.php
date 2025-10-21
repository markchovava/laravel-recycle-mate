<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecycleScheduleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=> $this->id,
            'updatedAt' => $this->updated_at,
            'createdAt' => $this->created_at,
            // ---------CENTER------------
            'centerId' => $this->centerId,
            'centerName' => $this->centerName,
            'centerAddress' => $this->centerAddress,
            'centerPhone' => $this->centerPhone,
            // ---------CUSTOMER------------
            'customerId' => $this->customerId,
            'customerName' => $this->customerName,
            'customerAddress' => $this->customerAddress,
            'customerPhone' => $this->customerPhone,
            'customerStatus' => $this->customerStatus,
            'requestTime' => $this->requestTime,
            'requestDate' => $this->requestDate,
            // ------------RECYCLER-----------
            'recyclerId' => $this->recyclerId,
            'recyclerName' => $this->recyclerName,
            'recyclerAddress' => $this->recyclerAddress,
            'recyclerPhone' => $this->recyclerPhone,
            'recyclerStatus' => $this->recyclerStatus,
            'collectionDate' => $this->collectionDate,
            'collectionTime' => $this->collectionTime,
            //
            'customer' => new UserResource($this->whenLoaded('customer')),
            'recycler' => new UserResource($this->whenLoaded('')),
            'center' => new RecycleCenterResource($this->whenLoaded('center')),
        ];
    }
}
