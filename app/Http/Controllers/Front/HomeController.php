<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Article;
use App\Services\TopsisService;

class HomeController extends Controller
{
    public function __construct(private readonly TopsisService $topsisService) {}

    public function index()
    {
        $featuredCar = Car::with(['brand', 'primaryImage', 'carType'])
            ->where('status', 'available')
            ->latest()
            ->first();

        $latestCars = Car::with(['brand', 'primaryImage', 'carType'])
            ->where('status', 'available')
            ->latest()
            ->take(3)
            ->get();

        $latestArticles = Article::with('category')
            ->latest()
            ->take(3)
            ->get();

        $officialPartners = $this->topsisService->getPublicOfficialPartners();

        return view('home', compact(
            'featuredCar',
            'latestCars',
            'latestArticles',
            'officialPartners'
        ));
    }
}
