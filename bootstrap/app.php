<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // ✅ Load admin routes with web middleware group
            Route::middleware('web')
                ->group(base_path('routes/admin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        // ✅ Register middleware aliases
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);

        // ✅ Ensure web middleware includes session
        $middleware->web(append: [
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // ✅ Handle authentication exceptions
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            // API requests return JSON
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 401);
            }

            // Admin authentication exception
            if ($request->is('admin/*') && !$request->is('admin/login') && !$request->is('admin/register')) {
                return redirect()->route('admin.login')
                    ->with('error', 'Please login to access admin panel.');
            }

            // Frontend user authentication exception
            return redirect()->route('login')
                ->with('error', 'Please login to continue.');
        });
    })->create();
