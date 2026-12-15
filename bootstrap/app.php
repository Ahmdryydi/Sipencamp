<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Throwable $e) {
            return response(
                '<pre style="background:#111;color:#ff6b6b;padding:20px;font-size:14px;white-space:pre-wrap;">'
                . "ERROR : " . $e->getMessage() . "\n"
                . "FILE  : " . $e->getFile() . " (Line " . $e->getLine() . ")\n\n"
                . $e->getTraceAsString()
                . '</pre>',
                500
            );
        });
    })->create();

if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL'])) {
    $app->useStoragePath('/tmp/storage');
}

return $app;