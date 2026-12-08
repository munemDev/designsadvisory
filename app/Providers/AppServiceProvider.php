<?php

namespace App\Providers;

use App\Models\Brief;
use App\Models\Order;
use App\Models\SavedLogoDesign;
use App\Models\User;
use App\Policies\BriefPolicy;
use App\Policies\OrderPolicy;
use App\Policies\SavedLogoDesignPolicy;
use App\Services\LogoMaker\EngineAssets;
use App\Services\Payments\GatewayManager;
use App\Support\Brand;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(EngineAssets::class);
        $this->app->singleton(GatewayManager::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        // Error pages render outside the "web" middleware; give every view an empty error bag by default.
        \Illuminate\Support\Facades\View::share('errors', new \Illuminate\Support\ViewErrorBag);

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        Gate::policy(SavedLogoDesign::class, SavedLogoDesignPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Brief::class, BriefPolicy::class);

        // Role-based permissions for staff. Admin can do everything; managers handle day-to-day operations.
        Gate::before(fn (User $u) => $u->isAdmin() ? true : null);
        Gate::define('access-admin', fn (User $u) => $u->isStaff() && $u->is_active);
        Gate::define('manage-operations', fn (User $u) => $u->isStaff()); // leads, orders, briefs, designs, applications
        Gate::define('manage-content', fn (User $u) => $u->isStaff()); // portfolio, testimonials, faqs, pages, media
        Gate::define('manage-catalog', fn (User $u) => false); // packages & prices: admin only
        Gate::define('manage-settings', fn (User $u) => false); // settings, users, seo, logo engine: admin only

        RateLimiter::for('forms', fn (Request $r) => [
            Limit::perMinute(6)->by('forms:'.$r->ip()),
            Limit::perHour(40)->by('forms-h:'.$r->ip()),
        ]);
        RateLimiter::for('maker', fn (Request $r) => Limit::perMinute(90)->by('maker:'.($r->user()?->id ?: $r->ip())));
        RateLimiter::for('login', fn (Request $r) => Limit::perMinute(5)->by(strtolower((string) $r->input('email')).'|'.$r->ip()));
        RateLimiter::for('checkout', fn (Request $r) => Limit::perMinute(5)->by('checkout:'.$r->ip()));

        View::composer('*', function ($view) {
            static $shared = null;
            $shared ??= ['brand' => Brand::all()];
            $view->with($shared);
        });
    }
}
