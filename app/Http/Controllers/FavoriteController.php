<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle(Request $request, $listingId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Favorilere eklemek için giriş yapmalısınız.',
                'login_required' => true
            ], 401);
        }

        $listing = Listing::findOrFail($listingId);
        $user = Auth::user();

        $favorite = Favorite::where('user_id', $user->id)
                           ->where('listing_id', $listingId)
                           ->first();

        if ($favorite) {
            // Favorilerden çıkar
            $favorite->delete();
            $isFavorited = false;
        } else {
            // Favorilere ekle
            Favorite::create([
                'user_id' => $user->id,
                'listing_id' => $listingId
            ]);
            $isFavorited = true;
        }

        return response()->json([
            'success' => true,
            'is_favorited' => $isFavorited,
            'message' => $isFavorited ? 'Favorilere eklendi' : 'Favorilerden çıkarıldı'
        ]);
    }

    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $favorites = Favorite::with(['listing.category', 'listing.city', 'listing.district', 'listing.approvedReviews'])
                             ->where('user_id', $user->id)
                             ->latest()
                             ->paginate(12);

        return view('dashboard.favorites', compact('favorites'));
    }
}
