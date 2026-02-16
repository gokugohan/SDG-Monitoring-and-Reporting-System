<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MunicipalityResource;
use App\Models\Municipality;

class MunicipalityApiController extends Controller
{
    public function index()
    {
        $municipalities = Municipality::all();

        return MunicipalityResource::collection($municipalities);
    }

    public function show(int $id)
    {
        $municipality = Municipality::findOrFail($id);

        return new MunicipalityResource($municipality);
    }
}
