<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'designation' => $this->designation,
            'joining_date' => $this->joining_date->format('Y-m-d'),
            'is_active' => $this->is_active,
            'years_of_service' => $this->years_of_service,
            'is_highlighted' => $this->is_highlighted,
        ];
    }
}
