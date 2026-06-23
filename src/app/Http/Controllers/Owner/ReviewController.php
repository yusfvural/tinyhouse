<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $owner = Auth::user();

        // Owner'ın evlerine yapılan tüm yorumları getir
        $reviews = Review::whereHas('tinyHouse', function ($query) use ($owner) {
                $query->where('owner_id', $owner->id);
            })
            ->with(['user', 'tinyHouse', 'reservation'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // İstatistikler
        $totalReviews = Review::whereHas('tinyHouse', function ($query) use ($owner) {
            $query->where('owner_id', $owner->id);
        })->count();

        $averageRating = Review::whereHas('tinyHouse', function ($query) use ($owner) {
            $query->where('owner_id', $owner->id);
        })->avg('rating');

        $ratingDistribution = [];
        for ($i = 1; $i <= 5; $i++) {
            $ratingDistribution[$i] = Review::whereHas('tinyHouse', function ($query) use ($owner) {
                $query->where('owner_id', $owner->id);
            })->where('rating', $i)->count();
        }

        return view('owner.reviews.index', compact('reviews', 'totalReviews', 'averageRating', 'ratingDistribution'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Owner'lar yorum oluşturamaz, sadece görüntüleyebilir
        abort(403);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Owner'lar yorum oluşturamaz, sadece görüntüleyebilir
        abort(403);
    }

    /**
     * Display the specified resource.
     */
    public function show(Review $review)
    {
        // Yetki kontrolü: Bu yorum owner'ın evlerine mi ait?
        if ($review->tinyHouse->owner_id !== Auth::id()) {
            abort(403, 'Bu yorumu görüntüleme yetkiniz yok.');
        }

        return view('owner.reviews.show', compact('review'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Review $review)
    {
        // Owner'lar yorumları düzenleyemez
        abort(403);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Review $review)
    {
        // Owner'lar yorumları güncelleyemez
        abort(403);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Review $review)
    {
        // Owner'lar yorumları silemez (admin silebilir)
        abort(403);
    }
}
