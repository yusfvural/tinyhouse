<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TinyHouse;
use Illuminate\Http\Request;

class TinyHouseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tinyHouses = TinyHouse::with('owner')->latest()->paginate(10);
        return view('admin.tiny-houses.index', compact('tinyHouses'));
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
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TinyHouse $tinyHouse)
    {
        return view('admin.tiny-houses.edit', compact('tinyHouse'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TinyHouse $tinyHouse)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price_per_night' => 'required|numeric|min:1',
            'capacity' => 'required|integer|min:1',
            'location' => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        $tinyHouse->update($request->all());

        return redirect()->route('admin.tiny-houses.index')->with('success', 'İlan başarıyla güncellendi.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TinyHouse $tinyHouse)
    {
        $tinyHouse->delete();
        return redirect()->route('admin.tiny-houses.index')->with('success', 'İlan başarıyla silindi.');
    }
}
