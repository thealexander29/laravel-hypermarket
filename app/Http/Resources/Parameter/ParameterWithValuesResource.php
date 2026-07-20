<?php

namespace App\Http\Resources\Parameter;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ParameterWithValuesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'title'             => $this->title,
            'label'             => $this->label,
            'filter_type'       => $this->filter_type,
            'filter_type_title' => $this->filter_type_title,
            'is_show_card'      => $this->is_show_card,
            'values'            => $this->values ?? [],
        ];
    }
}
