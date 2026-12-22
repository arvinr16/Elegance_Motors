<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Brand;
use App\Services\TopsisService;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function __construct(private readonly TopsisService $topsisService) {}

    public function index(Request $request)
    {
        $query = Car::with(['brand', 'primaryImage', 'carType'])->latest();

        if ($request->filled('brand')) {
            $query->where('brand_id', $request->brand);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $cars = $query->paginate(12);
        $brands = Brand::orderBy('name')->get();

        return view('cars.index', compact('cars', 'brands'));
    }

    public function show(Car $car)
    {
        $car->load(['brand', 'images', 'carType']);
        $officialPartners = $this->topsisService->getPublicOfficialPartners();

        return view('cars.show', compact('car', 'officialPartners'));
    }
}
