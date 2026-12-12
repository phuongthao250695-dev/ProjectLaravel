<?php

use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Đặt tên ngắn cho middleware để dùng trong routes: ->middleware('role:admin')
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
        ]);
        

        // Middleware `auth` và `guest` là **có sẵn** của Laravel, không cần tạo file. 
        // Middleware "auth": khách chưa đăng nhập bị chuyển tới đây. (Illuminate\Auth\Middleware\Authenticate)
        $middleware->redirectGuestsTo(fn () => route('login'));

        // Middleware "guest": user đã đăng nhập bị chuyển tới đây. (Illuminate\Auth\Middleware\RedirectIfAuthenticated)
        $middleware->redirectUsersTo(fn () => route('dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
