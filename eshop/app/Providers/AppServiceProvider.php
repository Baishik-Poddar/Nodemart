<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Wishlist;
use App\Repositories\Contracts\CouponRepositoryInterface;
use App\Repositories\Contracts\BannerRepositoryInterface;
use App\Repositories\Contracts\BrandRepositoryInterface;
use App\Repositories\Contracts\CmsPageRepositoryInterface;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Contracts\VendorRepositoryInterface;
use App\Repositories\EloquentBannerRepository;
use App\Repositories\EloquentBrandRepository;
use App\Repositories\EloquentCouponRepository;
use App\Repositories\EloquentCmsPageRepository;
use App\Repositories\EloquentOrderRepository;
use App\Repositories\EloquentProductRepository;
use App\Repositories\EloquentVendorRepository;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ProductRepositoryInterface::class, EloquentProductRepository::class);
        $this->app->bind(CouponRepositoryInterface::class, EloquentCouponRepository::class);
        $this->app->bind(VendorRepositoryInterface::class, EloquentVendorRepository::class);
        $this->app->bind(OrderRepositoryInterface::class, EloquentOrderRepository::class);
        $this->app->bind(BrandRepositoryInterface::class, EloquentBrandRepository::class);
        $this->app->bind(BannerRepositoryInterface::class, EloquentBannerRepository::class);
        $this->app->bind(CmsPageRepositoryInterface::class, EloquentCmsPageRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('pagination::default');

        View::composer('*', function ($view) {
            $cartCount          = 0;
            $cartAmount         = 0.0;
            $wishlistCount      = 0;
            $wishlistProductIds = [];

            if (Auth::check()) {
                // Cart totals
                $items = Cart::with('attribute')->where('user_id', Auth::id())->get();
                $cartCount = (int) $items->sum('quantity');
                foreach ($items as $item) {
                    $cartAmount += (float) ($item->attribute?->selling_price ?? 0) * $item->quantity;
                }

                // Wishlist from DB
                $dbWishlist         = Wishlist::where('user_id', Auth::id())->pluck('product_id')->toArray();
                $wishlistCount      = count($dbWishlist);
                $wishlistProductIds = $dbWishlist;
            } else {
                // Wishlist from session (guest) — guard against session not started
                try {
                    $sessionWishlist    = request()->session()->get('wishlist', []);
                    $wishlistCount      = count($sessionWishlist);
                    $wishlistProductIds = $sessionWishlist;
                } catch (\Exception $e) {
                    $wishlistCount      = 0;
                    $wishlistProductIds = [];
                }
            }

            $view->with('headerCartCount', $cartCount);
            $view->with('headerCartAmount', $cartAmount);
            $view->with('headerWishlistCount', $wishlistCount);
            $view->with('wishlistProductIds', $wishlistProductIds);
        });
    }
}
