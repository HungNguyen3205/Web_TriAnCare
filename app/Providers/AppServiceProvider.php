<?php

namespace App\Providers;

use App\Modules\Care\Services\CareAccess;
use App\Modules\Membership\Services\Entitlements;
use App\Modules\Messaging\Services\Notifier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(CareAccess::class);
        $this->app->scoped(Entitlements::class);
        $this->app->singleton(Notifier::class);

        // Mỗi module có thể có ServiceProvider riêng: app/Modules/<Tên>/<Tên>ServiceProvider.php
        foreach (glob(app_path('Modules/*/*ServiceProvider.php')) ?: [] as $file) {
            $module = basename(dirname($file));
            $this->app->register("App\\Modules\\{$module}\\".basename($file, '.php'));
        }
    }

    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));
        Model::preventLazyLoading(! $this->app->isProduction() && ! $this->app->runningInConsole() && (bool) env('DANAVA_STRICT_LAZY', false));

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }
    }
}
