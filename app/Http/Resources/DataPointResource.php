<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DataPointResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'year' => $this->year,
            'value' => $this->value,
            'unit' => $this->unit,
            'notes' => $this->notes,
            'indicator' => $this->whenLoaded('indicator', fn() => [
                'id' => $this->indicator->id,
                'code' => $this->indicator->code,
                'title' => $this->indicator->title,
                'sdg_number' => $this->indicator->sdg?->number,
            ]),
            'municipality' => $this->whenLoaded('municipality', fn() => $this->municipality ? [
                'id' => $this->municipality->id,
                'name' => $this->municipality->name,
                'code' => $this->municipality->code,
            ] : null),
            'organization' => $this->whenLoaded('organization', fn() => $this->organization?->name),
        ];
    }
}
