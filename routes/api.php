<?php

use App\Http\Controllers\Api\V1\SdgApiController;
use App\Http\Controllers\Api\V1\IndicatorApiController;
use App\Http\Controllers\Api\V1\MunicipalityApiController;
use App\Http\Controllers\Api\V1\DataPointApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:60,1')->group(function () {
    Route::apiResource('sdgs', SdgApiController::class)->only(['index', 'show']);
    Route::apiResource('indicators', IndicatorApiController::class)->only(['index', 'show']);
    Route::apiResource('municipalities', MunicipalityApiController::class)->only(['index', 'show']);
    Route::apiResource('data-points', DataPointApiController::class)->only(['index', 'show']);
});
