<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ownerId = Auth::id();

        $reservations = Reservation::whereHas('tinyHouse', function ($query) use ($ownerId) {
            $query->where('owner_id', $ownerId);
        })->with(['tinyHouse', 'user'])->latest()->paginate(15);

        return view('owner.reservations.index', compact('reservations'));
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
        // Detaylar için gelecekte doldurulabilir.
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
    public function update(Request $request, Reservation $reservation)
    {
        // Yetki Kontrolü: Ev sahibi, sadece kendi evine yapılan rezervasyonu güncelleyebilir.
        if ($reservation->tinyHouse->owner_id !== Auth::id()) {
            abort(403, 'Bu işlem için yetkiniz yok.');
        }

        $request->validate([
            'status' => ['required', Rule::in(['confirmed', 'cancelled'])]
        ]);

        $reservation->update(['status' => $request->status]);

        return redirect()->route('owner.reservations.index')->with('success', 'Rezervasyon durumu başarıyla güncellendi.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
