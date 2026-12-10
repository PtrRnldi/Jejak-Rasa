<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlaceController extends Controller
{
    public function index()
    {
        $places = Place::with('user', 'reviews')->latest()->get();
        return view('places.index', compact('places'));
    }

    public function create()
    {
        return view('places.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'vibe_tag' => 'required|string|max:100',
            'cover_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = $request->file('cover_image')->store('places', 'public');

        Place::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'category' => $request->category,
            'address' => $request->address,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'vibe_tag' => $request->vibe_tag,
            'cover_image' => $imagePath,
        ]);

        // Tambah +20 poin ke user karena membagikan tempat kuliner baru
        auth()->user()->increment('points', 20);

        return redirect()->route('places.index')->with('success', 'Tempat berhasil ditambahkan! Kamu dapat +20 Poin.');
    }

    public function show(Place $place)
    {
        $place->load('user', 'reviews.user');
        return view('places.show', compact('place'));
    }


    public function edit(Place $place)
    {
        abort_if($place->user_id !== auth()->id(), 403, 'Anda tidak berhak mengedit tempat ini.');

        return view('places.edit', compact('place'));
    }

    public function update(Request $request, Place $place)
    {
        abort_if($place->user_id !== auth()->id(), 403, 'Anda tidak berhak mengubah tempat ini.');

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|string|max:100',
            'vibe_tag'    => 'required|string|max:100',
            'address'     => 'required|string|max:255',
            'description' => 'nullable|string',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($place->cover_image) {
                Storage::disk('public')->delete($place->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('places', 'public');
        }

        $place->update($validated);

        return redirect()->route('places.show', $place)
            ->with('success', 'Data tempat berhasil diperbarui.');
    }

    public function destroy(Place $place)
    {
        abort_if($place->user_id !== auth()->id(), 403, 'Anda tidak berhak menghapus tempat ini.');

        if ($place->cover_image) {
            Storage::disk('public')->delete($place->cover_image);
        }

        $place->delete();

        return redirect()->route('places.index')
            ->with('success', 'Tempat berhasil dihapus.');
    }
}