<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Reservation;
use App\Models\Payment;
use App\Models\Review;

class OwnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $owner = Auth::user();
        $totalHouses = $owner->tinyHouses()->count();

        // Sadece onaylanmış rezervasyonları al
        $reservations = Reservation::whereHas('tinyHouse', function ($query) use ($owner) {
                $query->where('owner_id', $owner->id);
            })
            ->where('status', 'confirmed')
            ->with('tinyHouse')
            ->get();

        $totalReservations = $reservations->count();
        $totalRevenue = Payment::whereIn('reservation_id', $reservations->pluck('id'))->where('status', 'completed')->sum('amount');

        // Son yorumları al - ev sahibinin evlerine yapılan son 5 yorum
        $recentReviews = Review::whereHas('tinyHouse', function ($query) use ($owner) {
                $query->where('owner_id', $owner->id);
            })
            ->with(['user', 'tinyHouse'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $calendarEvents = $reservations->map(function ($reservation) {
            return [
                'title' => $reservation->tinyHouse->title,
                'start' => $reservation->check_in->toDateString(),
                'end' => $reservation->check_out->addDay()->toDateString(), // FullCalendar'da bitiş tarihi exclusive'dir.
                'backgroundColor' => '#28a745',
                'borderColor' => '#28a745',
                'textColor' => '#ffffff',
                'extendedProps' => [
                    'customer' => $reservation->user->name . ' ' . $reservation->user->surname,
                    'reservationId' => $reservation->id,
                    'status' => $reservation->status
                ]
            ];
        })->toArray();

        return view('owner.dashboard', compact('totalHouses', 'totalReservations', 'totalRevenue', 'calendarEvents', 'recentReviews'));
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
