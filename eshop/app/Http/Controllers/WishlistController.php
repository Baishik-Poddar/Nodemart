<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Display the user's wishlist.
     * Auth users: from DB (and merge any session wishlist first).
     * Guests: from session.
     */
    public function index(Request $request)
    {
        $categories = Category::orderBy('cname')->get();

        if (Auth::check()) {
            $this->mergeSessionWishlist($request);
            $wishlistProductIds = Wishlist::where('user_id', Auth::id())
                ->pluck('product_id')
                ->toArray();
        } else {
            $wishlistProductIds = $request->session()->get('wishlist', []);
        }

        $products = Product::with(['category', 'attributes'])
            ->withMin('attributes', 'selling_price')
            ->where('status', 1)
            ->whereIn('id', $wishlistProductIds)
            ->get();

        return view('store.wishlist', compact('categories', 'products', 'wishlistProductIds'));
    }

    /**
     * Toggle a product in the wishlist.
     * Works for both guests (session) and auth users (DB).
     */
    public function toggle(Request $request, Product $product)
    {
        if (Auth::check()) {
            $this->mergeSessionWishlist($request);

            $existing = Wishlist::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->first();

            if ($existing) {
                $existing->delete();
                $added = false;
            } else {
                Wishlist::create([
                    'user_id'    => Auth::id(),
                    'product_id' => $product->id,
                ]);
                $added = true;
            }
        } else {
            $wishlist = $request->session()->get('wishlist', []);

            if (in_array($product->id, $wishlist, true)) {
                $wishlist = array_values(array_filter($wishlist, fn ($id) => $id !== $product->id));
                $added = false;
            } else {
                $wishlist[] = $product->id;
                $added = true;
            }

            $request->session()->put('wishlist', $wishlist);
        }

        return back()->with(
            $added ? 'success' : 'info',
            $added ? 'Added to wishlist.' : 'Removed from wishlist.'
        );
    }

    /**
     * Explicitly remove a product from wishlist (for the wishlist page).
     */
    public function remove(Request $request, Product $product)
    {
        if (Auth::check()) {
            Wishlist::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->delete();
        } else {
            $wishlist = array_values(array_filter(
                $request->session()->get('wishlist', []),
                fn ($id) => $id !== $product->id
            ));
            $request->session()->put('wishlist', $wishlist);
        }

        return back()->with('info', 'Removed from wishlist.');
    }

    /**
     * When a guest logs in, their session wishlist items are merged into the DB.
     * Called automatically on index/toggle for auth users.
     */
    private function mergeSessionWishlist(Request $request): void
    {
        if (! Auth::check()) {
            return;
        }

        $sessionWishlist = $request->session()->get('wishlist', []);

        if (empty($sessionWishlist)) {
            return;
        }

        foreach ($sessionWishlist as $productId) {
            Wishlist::firstOrCreate([
                'user_id'    => Auth::id(),
                'product_id' => (int) $productId,
            ]);
        }

        $request->session()->forget('wishlist');
    }
}
