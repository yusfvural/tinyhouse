<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservations = Auth::user()->reservations()->with('tinyHouse')->latest()->paginate(10);
        return view('tenant.reservations.index', compact('reservations'));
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
    public function destroy(Reservation $reservation)
    {
        // Yetki Kontrolü
        if ($reservation->user_id !== Auth::id()) {
            abort(403, 'Bu işlem için yetkiniz yok.');
        }

        // Kural: Sadece beklemedeki (pending) rezervasyonlar iptal edilebilir.
        if ($reservation->status !== 'pending') {
            return back()->with('error', 'Sadece "Onay Bekleyen" rezervasyonlarınızı iptal edebilirsiniz.');
        }

        $reservation->delete();

        return redirect()->route('tenant.reservations.index')->with('success', 'Rezervasyon başarıyla iptal edildi.');
    }
}
