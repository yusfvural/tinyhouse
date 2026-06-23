<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\TinyHouse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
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
        if (!Auth::check()) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Rezervasyon yapmak için giriş yapmalısınız.'], 401);
            }
            return redirect()->route('login')->with('error', 'Rezervasyon yapmak için giriş yapmalısınız.');
        }

        $request->validate([
            'tiny_house_id' => 'required|exists:tiny_houses,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        $tinyHouse = TinyHouse::findOrFail($request->tiny_house_id);

        // Bu tarihler arasında başka rezervasyon var mı diye kontrol et (confirmed ve pending)
        $existingReservation = Reservation::where('tiny_house_id', $tinyHouse->id)
            ->whereIn('status', ['confirmed', 'pending'])
            ->where(function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    // Yeni rezervasyonun başlangıcı mevcut rezervasyonun aralığında mı?
                    $q->where('check_in', '<=', $request->check_in)
                      ->where('check_out', '>', $request->check_in);
                })->orWhere(function ($q) use ($request) {
                    // Yeni rezervasyonun bitişi mevcut rezervasyonun aralığında mı?
                    $q->where('check_in', '<', $request->check_out)
                      ->where('check_out', '>=', $request->check_out);
                })->orWhere(function ($q) use ($request) {
                    // Yeni rezervasyon mevcut rezervasyonu tamamen kapsıyor mu?
                    $q->where('check_in', '>=', $request->check_in)
                      ->where('check_out', '<=', $request->check_out);
                });
            })->exists();

        if ($existingReservation) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Seçtiğiniz tarihler arasında bu ev müsait değil. Lütfen başka tarihler seçin.'], 422);
            }
            return back()->with('error', 'Seçtiğiniz tarihler arasında bu ev müsait değil. Lütfen başka tarihler seçin.');
        }

        $checkIn = new Carbon($request->check_in);
        $checkOut = new Carbon($request->check_out);
        $nights = $checkIn->diffInDays($checkOut);
        $totalPrice = $tinyHouse->price_per_night * $nights;

        $reservation = Reservation::create([
            'tiny_house_id' => $tinyHouse->id,
            'user_id' => Auth::id(),
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'total_price' => $totalPrice,
            'status' => 'pending', // Her yeni rezervasyon onay bekler
            'payment_status' => 'pending',
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => 'Rezervasyon talebiniz başarıyla alınmıştır. Ev sahibi onayladıktan sonra size bilgi verilecektir.',
                'reservation' => [
                    'id' => $reservation->id,
                    'check_in' => $checkIn->format('d.m.Y'),
                    'check_out' => $checkOut->format('d.m.Y'),
                    'nights' => $nights,
                    'total_price' => number_format($totalPrice, 2),
                ],
                'redirect' => route('tenant.reservations.index')
            ]);
        }

        return redirect()->route('tenant.reservations.index')->with('success', 'Rezervasyon talebiniz başarıyla alınmıştır. Ev sahibi onayladıktan sonra size bilgi verilecektir.');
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
