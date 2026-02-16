<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndicatorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'title' => $this->title,
            'description' => $this->description,
            'unit' => $this->unit,
            'target_value' => $this->target_value,
            'target_year' => $this->target_year,
            'progress_to_target' => $this->progress_to_target,
            'latest_value' => $this->latestValue,
            'latest_year' => $this->latestYear,
            'sdg' => [
                'id' => $this->sdg->id,
                'number' => $this->sdg->number,
                'title' => $this->sdg->title,
            ],
            'status' => $this->whenLoaded('status', fn() => [
                'name' => $this->status->name,
                'color' => $this->status->color,
            ]),
            'category' => $this->whenLoaded('category', fn() => $this->category?->name),
            'organizations' => $this->whenLoaded('organizations', fn() => $this->organizations->pluck('name')),
        ];
    }
}
