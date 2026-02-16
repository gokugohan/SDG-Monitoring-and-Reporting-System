<?php

namespace App\Http\Resources;

use App\Models\Sdg;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MunicipalityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
        ];

        // Include SDG scores when showing individual municipality
        if ($request->routeIs('*.show')) {
            $sdgs = Sdg::all();
            $scores = [];
            foreach ($sdgs as $sdg) {
                $score = $sdg->getMunicipalityScore($this->id);
                $scores[] = [
                    'sdg_number' => $sdg->number,
                    'sdg_title' => $sdg->title,
                    'score' => $score,
                ];
            }
            $data['sdg_scores'] = $scores;
        }

        return $data;
    }
}
