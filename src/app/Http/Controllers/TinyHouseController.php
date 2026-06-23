<?php

namespace App\Http\Controllers;

use App\Models\TinyHouse;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TinyHouseController extends Controller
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
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(TinyHouse $tinyHouse)
    {
        // Sadece aktif olan ilanlar görüntülenebilir.
        if (!$tinyHouse->is_active) {
            abort(404);
        }

        $tinyHouse->load(['images', 'reviews.user']);

        // Ortalama puanı hesapla
        $averageRating = $tinyHouse->reviews->avg('rating') ?? 0;
        $totalReviews = $tinyHouse->reviews->count();

        return view('tiny-houses.show', compact('tinyHouse', 'averageRating', 'totalReviews'));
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

    /**
     * Get unavailable dates for a tiny house
     */
    public function getUnavailableDates(TinyHouse $tinyHouse)
    {
        $reservations = Reservation::where('tiny_house_id', $tinyHouse->id)
            ->whereIn('status', ['confirmed', 'pending'])
            ->select('check_in', 'check_out')
            ->get();

        $unavailableDates = [];

        foreach ($reservations as $reservation) {
            $start = Carbon::parse($reservation->check_in);
            $end = Carbon::parse($reservation->check_out);

            // Rezervasyon aralığındaki tüm tarihleri ekle
            while ($start->lt($end)) {
                $unavailableDates[] = $start->format('Y-m-d');
                $start->addDay();
            }
        }

        return response()->json(['unavailableDates' => array_unique($unavailableDates)]);
    }
}
