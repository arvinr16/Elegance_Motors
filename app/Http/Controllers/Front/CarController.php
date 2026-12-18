<?php
// ============================================================
//  FILE: app/Http/Controllers/Front/CarController.php
//  REVISI dari versi PDF — index() sekarang menerima filter
//  brand & status dari query string (?brand=1&status=available)
//  yang dikirim oleh form filter di cars/index.blade.php
// ============================================================

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Brand;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::with(['brand', 'primaryImage'])->latest();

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
        $car->load('images');
        return view('cars.show', compact('car'));
    }
}
