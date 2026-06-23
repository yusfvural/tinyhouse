<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use App\Models\TinyHouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Temel istatistikler
        $totalUsers = User::count();
        $activeReservations = Reservation::where('status', 'confirmed')->count();
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');

        // Detaylı istatistikler (dashboard sağ tarafı için)
        $ownerCount = User::where('role', 'owner')->count();
        $tenantCount = User::where('role', 'tenant')->count();
        $pendingReservations = Reservation::where('status', 'pending')->count();
        $totalHouses = TinyHouse::count();

        // Son 12 ay için gelir grafiği
        $monthlyRevenue = Payment::select(
                DB::raw('YEAR(created_at) as year, MONTH(created_at) as month'),
                DB::raw('SUM(amount) as total')
            )
            ->where('status', 'completed')
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();

        // Son 12 ay için chart data hazırla
        $chartLabels = [];
        $chartData = [];

        // Son 12 ayın label'larını oluştur
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $chartLabels[] = $date->format('M Y');

            // Bu ay için veri var mı kontrol et
            $monthData = $monthlyRevenue->first(function ($item) use ($date) {
                return $item->year == $date->year && $item->month == $date->month;
            });

            $chartData[] = $monthData ? (float) $monthData->total : 0;
        }

        return view('admin.dashboard', compact(
            'totalUsers',
            'activeReservations',
            'totalRevenue',
            'chartLabels',
            'chartData',
            'ownerCount',
            'tenantCount',
            'pendingReservations',
            'totalHouses'
        ));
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
