<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\IndicatorResource;
use App\Models\Indicator;
use Illuminate\Http\Request;

class IndicatorApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Indicator::with(['sdg', 'status', 'category']);

        if ($request->filled('sdg_id')) {
            $query->where('sdg_id', $request->sdg_id);
        }

        if ($request->filled('status')) {
            $query->whereHas('status', fn($q) => $q->where('name', $request->status));
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('name', $request->category));
        }

        return IndicatorResource::collection($query->paginate($request->input('per_page', 25)));
    }

    public function show(int $id)
    {
        $indicator = Indicator::with(['sdg', 'status', 'category', 'organizations'])
            ->findOrFail($id);

        return new IndicatorResource($indicator);
    }
}
