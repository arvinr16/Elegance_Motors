<?php

use App\Http\Controllers\Api\PartnerApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public endpoint for official insurance partners (omits internal C3 commission)
Route::get('/dss/partners', [PartnerApiController::class, 'index'])->name('api.dss.partners');
