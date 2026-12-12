<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::get('/', fn () => response()->json(['status' => 'ok', 'app' => config('app.name', 'HabitTracker')]));
            Route::get('/health', fn () => response()->json(['status' => 'ok']));
            Route::get('/healthz', fn () => response()->json(['status' => 'ok']));
            Route::get('/ready', fn () => response()->json(['status' => 'ok']));
            Route::get('/api/health', fn () => response()->json(['status' => 'ok']));

            Route::middleware('api')
                ->prefix('api/mobile')
                ->group(base_path('routes/api_mobile.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->encryptCookies(except: ['jwt_token', 'habittracker_cookie_consent']);
        $middleware->alias([
            'auth.jwt'   => \App\Http\Middleware\JWTMiddleware::class,
            'role.admin' => \App\Http\Middleware\CheckAdminRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();