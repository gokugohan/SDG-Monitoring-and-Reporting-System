<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\DataPointResource;
use App\Models\DataPoint;
use Illuminate\Http\Request;

class DataPointApiController extends Controller
{
    public function index(Request $request)
    {
        $query = DataPoint::approved()->with(['indicator.sdg', 'municipality', 'organization']);

        if ($request->filled('indicator_id')) {
            $query->where('indicator_id', $request->indicator_id);
        }

        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        if ($request->filled('municipality_id')) {
            $query->where('municipality_id', $request->municipality_id);
        }

        return DataPointResource::collection(
            $query->orderBy('year', 'desc')->paginate($request->input('per_page', 25))
        );
    }

    public function show(int $id)
    {
        $dataPoint = DataPoint::approved()
            ->with(['indicator.sdg', 'municipality', 'organization'])
            ->findOrFail($id);

        return new DataPointResource($dataPoint);
    }
}
