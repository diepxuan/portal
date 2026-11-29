<?php

use Diepxuan\Support\Http\Middleware\SessionDomain;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->validateCsrfTokens(['simba/si/vch/year/select']);
        // Cookie session/XSRF theo host: Portal chay tren ca
        // portaldev.diepxuan.io.vn, portal.diepxuan.corp va portal.diepxuan.io.vn.
        $middleware->append(SessionDomain::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // API trả JSON thay vì redirect /login khi thiếu token.
        // Không có dòng này, app mobile gọi /api/* sẽ nhận HTML trang login
        // (HTTP 302) thay vì 401 JSON -> rất khó debug.
        $exceptions->shouldRenderJsonWhen(
            static fn (Request $request): bool => $request->is('api/*') || $request->expectsJson()
        );
    })->create();
