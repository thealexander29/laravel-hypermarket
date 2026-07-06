<?php

namespace App\Http\Resources\Parameter;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ParameterWithPivotValueResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'    => $this->id,
            'title' => $this->title,
            'label' => $this->label,
            'value' => $this->getOriginal('pivot_value'),
        ];
    }
}
