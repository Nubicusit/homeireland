<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();

        // 1. N+1 Query Prevention & Strict Loading
        Model::preventLazyLoading(! app()->isProduction());
        Model::handleLazyLoadingViolationUsing(function ($model, $relation) {
            $class = get_class($model);
            Log::warning("N+1 Lazy Loading Violation Detected: Relation [{$relation}] was lazy-loaded on model [{$class}]. Please use eager loading with(['{$relation}']).");
        });

        // 2. Security Blade Directives
        Blade::directive('maskId', function ($expression) {
            return "<?php echo app(\App\Contracts\SecurityServiceInterface::class)->maskId({$expression}); ?>";
        });

        Blade::directive('obfuscateId', function ($expression) {
            return "<?php echo app(\App\Contracts\SecurityServiceInterface::class)->obfuscateId({$expression}); ?>";
        });

        // 3. RBAC Blade Directives
        Blade::directive('role', function ($expression) {
            return "<?php if(auth()->check() && auth()->user()->hasRole({$expression})): ?>";
        });

        Blade::directive('endrole', function () {
            return "<?php endif; ?>";
        });

        Blade::directive('admin', function () {
            return "<?php if(auth()->check() && auth()->user()->isAdmin()): ?>";
        });

        Blade::directive('endadmin', function () {
            return "<?php endif; ?>";
        });

        Blade::directive('hasanyrole', function ($expression) {
            return "<?php if(auth()->check() && auth()->user()->hasRole({$expression})): ?>";
        });

        Blade::directive('endhasanyrole', function () {
            return "<?php endif; ?>";
        });
    }
}
