<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::with('animal')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(8);

        return view('user.wishlist', compact('wishlists'));
    }

    public function toggle(Animal $animal)
    {
        $wishlist = Wishlist::where('user_id', auth()->id())
            ->where('animal_id', $animal->id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();

            return back()->with('success', 'Hewan berhasil dihapus dari favorit.');
        }

        Wishlist::create([
            'user_id'   => auth()->id(),
            'animal_id' => $animal->id,
        ]);

        return back()->with('success', 'Hewan berhasil ditambahkan ke favorit.');
    }

    public function destroy($id)
    {
        $wishlist = Wishlist::where('user_id', auth()->id())
            ->where('id', $id)
            ->firstOrFail();

        $wishlist->delete();

        return back()->with('success', 'Hewan berhasil dihapus dari favorit.');
    }
}