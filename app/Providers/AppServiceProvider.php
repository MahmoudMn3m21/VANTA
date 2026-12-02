<?php

namespace App\Providers;

use App\Models\Favorite;
use App\Models\GuestUser;
use App\Models\Message;
use App\Models\orders;
use App\Models\User;
use App\Observers\GuestUserNotificationObserver;
use App\Observers\MessageNotificationObserver;
use App\Observers\OrderNotificationObserver;
use App\Observers\UserNotificationObserver;
use App\Services\BrandingService;
use App\Services\SeoService;
use App\Models\Category;
use App\Models\Cities;
use App\Models\products;
use App\Models\shoppingCart;
use App\Models\Type;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public $cartCount;

    public function register(): void
    {
        $this->app->singleton(BrandingService::class);
        $this->app->singleton(SeoService::class);
        $this->app->singleton(\App\Services\PdfService::class);
        $this->app->singleton(\App\Services\AdminNotificationService::class);
    }

    public function boot(): void
    {
        $this->useBuiltAssetsOffLoopback();

        View::share('branding', app(BrandingService::class));

        $shareNavData = function ($view) {
            $categories = Category::where('is_active', 1)->get();
            $types = Type::where('is_active', 1)->get();
            $cities = Cities::where('is_active', 1)->get();

            if (Auth::check()) {
                $cartCount = shoppingCart::purchasableLineCount(Auth::id());
                $favoriteProductIds = Schema::hasTable('favorites')
                    ? Favorite::query()->where('user_id', Auth::id())->pluck('product_id')->all()
                    : [];
            } else {
                $cartCount = shoppingCart::purchasableLineCount(null);
                $favoriteProductIds = [];
            }

            $view->with(compact('categories', 'types', 'cartCount', 'cities', 'favoriteProductIds'));
            Lang::addNamespace('web', resource_path('lang/'.app()->getLocale().'/web'));
        };

        View::composer([
            'components.web.*',
            'index',
            'cart.*',
            'checkout.*',
            'product.*',
            'contact_us',
            'legal',
            'guides.*',
            'account.*',
            'components.account.*',
        ], $shareNavData);

        View::composer('index', function ($view) use ($shareNavData) {
            $shareNavData($view);

            $with = ['productImages', 'category', 'type', 'season', 'productItems'];
            $featuredProducts = products::with($with)
                ->sellable()
                ->where('is_highest', 1)
                ->orderByDesc('name')
                ->limit(9)
                ->get();
            $latestProducts = products::with($with)
                ->sellable()
                ->when($featuredProducts->isNotEmpty(), function ($query) use ($featuredProducts) {
                    $query->whereNotIn('id', $featuredProducts->pluck('id'));
                })
                ->orderByDesc('created_at')
                ->limit(8)
                ->get();

            $view->with(compact('featuredProducts', 'latestProducts'));
        });

        orders::observe(OrderNotificationObserver::class);
        Message::observe(MessageNotificationObserver::class);
        User::observe(UserNotificationObserver::class);
        GuestUser::observe(GuestUserNotificationObserver::class);

        View::composer(['components.admin.aside', 'components.admin.navbar'], function ($view) {
            $notifications = app(\App\Services\AdminNotificationService::class);
            $view->with([
                'adminNotifications' => $notifications->counts(),
            ]);
        });

        View::composer('admin.*', function ($view) {
            $categories = Category::where('is_active', 1)->get();
            $types = Type::where('is_active', 1)->get();
            $view->with(compact('categories', 'types'));
        });

        $pageSeoMap = [
            'index' => 'home',
            'legal' => 'legal',
            'contact_us' => 'contact',
            'cart.index' => 'cart',
            'checkout.address' => 'checkout',
            'guides.index' => 'guides',
        ];

        View::composer(array_keys($pageSeoMap), function ($view) use ($pageSeoMap) {
            if ($view->offsetExists('seo')) {
                return;
            }
            $pageKey = $pageSeoMap[$view->name()] ?? 'home';
            $view->with('seo', app(SeoService::class)->forPage($pageKey)->resolve());
        });

        View::composer('product.show', function ($view) {
            if ($view->offsetExists('seo') || ! $view->offsetExists('product')) {
                return;
            }
            $view->with('seo', app(SeoService::class)->forProduct($view->product)->resolve());
        });
    }

    /**
     * Vite's dev server is only reachable on this machine. Phones and the
     * public tunnel must use the built files in public/build instead.
     */
    private function useBuiltAssetsOffLoopback(): void
    {
        if ($this->app->runningInConsole()) {
            return;
        }

        $host = request()->getHost();

        if (in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
            return;
        }

        Vite::useHotFile(storage_path('framework/vite.hot.disabled'));
    }
}
