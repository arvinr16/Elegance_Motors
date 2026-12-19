<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TopsisService;
use Illuminate\Http\JsonResponse;

class PartnerApiController extends Controller
{
    public function __construct(private readonly TopsisService $topsis) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'showroom' => 'Elegance Motors',
            'module' => 'After-Sales Official Insurance Partners',
            'data' => $this->topsis->getPublicOfficialPartners(),
        ]);
    }
}
