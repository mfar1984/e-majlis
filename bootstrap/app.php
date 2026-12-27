<?php

use App\Http\Middleware\AdminPanel;
use App\Http\Middleware\AdminRequest;
use App\Http\Middleware\EnsurePermission;
use App\Http\Middleware\EnsureStaffIsActive;
use App\Http\Middleware\MarketingGate;
use App\Http\Middleware\SetLocaleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('admin')->prefix('admin')->name('admin.')->group(base_path('routes/admin.php'));
            Route::group([], base_path('routes/marketing.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'locale' => SetLocaleMiddleware::class,
            'staff.active' => EnsureStaffIsActive::class,
            'can.do' => EnsurePermission::class,
        ]);
        $middleware->group('marketing', [MarketingGate::class, SubstituteBindings::class]);
        $middleware->group('admin', ['web', AdminRequest::class, 'inertia.encrypt', AdminPanel::class]);

        // Akaun pelanggan belum wujud, jadi hanya panel admin yang memerlukan log masuk.
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route('admin.overview'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Ralat dalam panel admin dipaparkan dengan rupa panel, kecuali semasa membangun supaya butirannya kelihatan.
        $exceptions->respond(function (Response $response, Throwable $error, Request $request) {
            $status = $response->getStatusCode();

            if (! $request->is('admin', 'admin/*') || ! in_array($status, [403, 404, 419, 429, 500, 503]) || $request->expectsJson() && ! $request->inertia()) {
                return $response;
            }

            if ($status >= 500 && config('app.debug')) {
                return $response;
            }

            if ($status === 419) {
                return back()->withErrors(['session' => __('admin.errors.session')]);
            }

            // Laluan yang tidak wujud tidak melalui middleware panel, jadi bahasa lalainya ditetapkan di sini.
            if (! $request->route()) {
                app()->setLocale(config('admin.default_locale'));
            }

            Inertia::setRootView('admin');

            return Inertia::render('Error', [
                'title' => __("admin.errors.$status.title"),
                'about' => __("admin.errors.$status.about"),
                'home' => __('admin.errors.home'),
            ])->toResponse($request)->setStatusCode($status);
        });
    })->create();
