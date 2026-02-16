<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SdgResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'number' => $this->number,
            'title' => $this->title,
            'description' => $this->description,
            'color_code' => $this->color_code,
            'icon_url' => $this->icon_url,
            'score' => $this->composite_score,
            'performance_label' => $this->performance_label,
            'indicators_count' => $this->indicators_count ?? $this->indicators->count(),
            'indicators' => IndicatorResource::collection($this->whenLoaded('indicators')),
        ];
    }
}
