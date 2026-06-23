<?php

namespace App\Http\Controllers;

use App\Models\TinyHouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $currentPage = request()->get('page', 1);
        $cacheKey = 'tinyhouses.page.' . $currentPage;

        $tinyHouses = Cache::remember($cacheKey, now()->addMinutes(10), function () {
            return TinyHouse::where('is_active', true)
                ->with(['images' => function ($query) {
                    $query->where('is_primary', true);
                }, 'reviews'])
                ->latest()
                ->paginate(12);
        });

        // Her tiny house için ortalama rating hesapla
        $tinyHouses->getCollection()->transform(function ($tinyHouse) {
            $tinyHouse->average_rating = $tinyHouse->reviews->avg('rating') ?? 0;
            $tinyHouse->total_reviews = $tinyHouse->reviews->count();
            return $tinyHouse;
        });

        return view('home', compact('tinyHouses'));
    }
}
