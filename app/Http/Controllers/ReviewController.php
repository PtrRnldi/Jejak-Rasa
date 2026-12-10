<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    public function store(Request $request, Place $place)
    {
        $validated = $request->validate([
            'rating'     => 'required|integer|min:1|max:5',
            'visited_at' => 'required|date',
            'comment'    => 'required|string|min:15',
            'photo'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = null;
        $earnedPoints = 10;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('reviews', 'public');
            $earnedPoints = 15;
        }

        $place->reviews()->create([
            'user_id'    => auth()->id(),
            'rating'     => $validated['rating'],
            'visited_at' => $validated['visited_at'],
            'comment'    => $validated['comment'],
            'photo'      => $photoPath,
        ]);

        auth()->user()->increment('points', $earnedPoints);

        return back()->with('success', "Ulasan berhasil ditambahkan! (+{$earnedPoints} Poin)");
    }

    public function destroy(Review $review)
    {
        abort_if($review->user_id !== auth()->id(), 403, 'Anda hanya dapat menghapus ulasan milik sendiri.');

        $deductPoints = $review->photo ? 15 : 10;

        if ($review->photo) {
            Storage::disk('public')->delete($review->photo);
        }

        $review->delete();

        // Kurangi poin secara aman agar tidak minus
        $user = auth()->user();
        if (($user->points ?? 0) >= $deductPoints) {
            $user->decrement('points', $deductPoints);
        }

        return back()->with('success', 'Ulasan Anda berhasil dihapus.');
    }
}