<?php

use App\Http\Middleware\EnsureOnboarded;
use App\Http\Middleware\RequestContext;
use App\Http\Middleware\RequireArea;
use App\Http\Middleware\RequireScope;
use App\Http\Middleware\ResolveActiveProfile;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Mỗi module sở hữu file route riêng: routes/modules/*.php (web) và routes/api/*.php (/api/v1).
            foreach (glob(__DIR__.'/../routes/modules/*.php') ?: [] as $file) {
                Route::middleware('web')->group($file);
            }
            foreach (glob(__DIR__.'/../routes/api/*.php') ?: [] as $file) {
                Route::middleware('api')->prefix('api/v1')->name('api.v1.')->group($file);
            }
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [RequestContext::class]);
        $middleware->alias([
            'onboarded' => EnsureOnboarded::class,
            'profile' => ResolveActiveProfile::class,
            'scope' => RequireScope::class,
            'area' => RequireArea::class,
        ]);
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('app.dashboard'));
        // Webhook của provider xác thực bằng chữ ký, không dùng CSRF token.
        $middleware->validateCsrfTokens(except: ['webhooks/*']);
        $middleware->trustProxies(at: env('TRUSTED_PROXIES') ? explode(',', (string) env('TRUSTED_PROXIES')) : null);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
