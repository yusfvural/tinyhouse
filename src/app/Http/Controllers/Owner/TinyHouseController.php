<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\TinyHouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TinyHouseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tinyHouses = Auth::user()->tinyHouses()->latest()->paginate(10);
        return view('owner.tiny-houses.index', compact('tinyHouses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('owner.tiny-houses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price_per_night' => 'required|numeric|min:1',
            'capacity' => 'required|integer|min:1',
            'location' => 'required|string|max:255',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $tinyHouse = Auth::user()->tinyHouses()->create($validatedData);

        if ($request->hasFile('images')) {
            $this->uploadAndAssociateImages($request, $tinyHouse);
        }

        return redirect()->route('owner.tiny-houses.index')->with('success', 'İlanınız başarıyla oluşturuldu ve onaya gönderildi.');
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
        // Yetki kontrolü: Ev sahibi sadece kendi ilanını düzenleyebilir.
        if ($tinyHouse->owner_id !== Auth::id()) {
            abort(403, 'Bu işlem için yetkiniz yok.');
        }
        return view('owner.tiny-houses.edit', compact('tinyHouse'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TinyHouse $tinyHouse)
    {
        if ($tinyHouse->owner_id !== Auth::id()) {
            abort(403);
        }

        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price_per_night' => 'required|numeric|min:1',
            'capacity' => 'required|integer|min:1',
            'location' => 'required|string|max:255',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $tinyHouse->update($validatedData);
        // İlan güncellendiğinde tekrar onaya düşmesi için is_active'i false yapıyoruz.
        $tinyHouse->is_active = false;
        $tinyHouse->save();

        if ($request->hasFile('images')) {
            // İsteğe bağlı: Önceki resimleri silmek isterseniz burada silebilirsiniz.
            // $this->deleteAssociatedImages($tinyHouse);
            $this->uploadAndAssociateImages($request, $tinyHouse);
        }

        return redirect()->route('owner.tiny-houses.index')->with('success', 'İlanınız başarıyla güncellendi ve tekrar onaya gönderildi.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TinyHouse $tinyHouse)
    {
        if ($tinyHouse->owner_id !== Auth::id()) {
            abort(403);
        }

        $this->deleteAssociatedImages($tinyHouse);
        $tinyHouse->delete();

        return redirect()->route('owner.tiny-houses.index')->with('success', 'İlan başarıyla silindi.');
    }

    private function uploadAndAssociateImages(Request $request, TinyHouse $tinyHouse)
    {
        foreach ($request->file('images') as $key => $imageFile) {
            $path = $imageFile->store('tiny-house-images', 'public');
            $tinyHouse->images()->create([
                'image_path' => $path,
                'is_primary' => ($key == 0 && $tinyHouse->images()->count() == 0), // Sadece ilk yüklemede ilk resmi ana resim yap
            ]);
        }
    }

    private function deleteAssociatedImages(TinyHouse $tinyHouse)
    {
        foreach ($tinyHouse->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }
    }
}
