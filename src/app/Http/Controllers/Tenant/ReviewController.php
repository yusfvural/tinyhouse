<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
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
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Reservation $reservation)
    {
        // Yetki Kontrolleri
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }
        if ($reservation->status !== 'confirmed' || !$reservation->check_out->isPast()) {
            return redirect()->route('tenant.reservations.index')->with('error', 'Sadece tamamlanmış konaklamalar için yorum yapabilirsiniz.');
        }
        if ($reservation->review) {
            return redirect()->route('tenant.reservations.index')->with('error', 'Bu konaklama için zaten yorum yaptınız.');
        }

        return view('tenant.reviews.create', compact('reservation'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'reservation_id' => 'required|exists:reservations,id|unique:reviews,reservation_id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $reservation = Reservation::findOrFail($request->reservation_id);

        // Yetki Kontrolü
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        Review::create([
            'reservation_id' => $reservation->id,
            'user_id' => $reservation->user_id,
            'tiny_house_id' => $reservation->tiny_house_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('tenant.reservations.index')->with('success', 'Değerli yorumunuz için teşekkür ederiz!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
