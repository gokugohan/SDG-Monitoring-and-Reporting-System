<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\SdgResource;
use App\Models\Sdg;

class SdgApiController extends Controller
{
    public function index()
    {
        $sdgs = Sdg::withCount('indicators')->get();

        return SdgResource::collection($sdgs);
    }

    public function show(int $id)
    {
        $sdg = Sdg::withCount('indicators')
            ->with(['indicators' => fn($q) => $q->with('status')])
            ->findOrFail($id);

        return new SdgResource($sdg);
    }
}
