<?php

// Workaround for OneDrive path issue - ensure cache directory is ready and writable
$cacheDir = __DIR__ . '/cache';
if (!is_dir($cacheDir)) {
    @mkdir($cacheDir, 0777, true);
}

// Ensure directory is writable by testing actual write capability
// This works around OneDrive's is_writable() false negative on Windows
$testFile = $cacheDir . '/.writable-test';
if (@file_put_contents($testFile, 'test')) {
    @unlink($testFile);
    // Directory is actually writable, ensure proper permissions on Windows
    if (PHP_OS_FAMILY === 'Windows') {
        @exec('icacls "' . str_replace('/', '\\', $cacheDir) . '" /grant Users:F /T >nul 2>&1');
    }
} else {
    // If we can't write, try to fix permissions
    if (PHP_OS_FAMILY === 'Windows') {
        @exec('icacls "' . str_replace('/', '\\', $cacheDir) . '" /grant Users:F /T >nul 2>&1');
    } else {
        @chmod($cacheDir, 0777);
    }
}

$cacheFiles = [
    'packages.php' => "<?php return array (\n);\n",
    'services.php' => "<?php return array (\n);\n",
    'providers.php' => "<?php return array (\n);\n",
    '.gitignore' => "*\n!.gitignore\n"
];
foreach ($cacheFiles as $file => $content) {
    $filePath = $cacheDir . '/' . $file;
    if (!file_exists($filePath)) {
        @file_put_contents($filePath, $content);
    }
}

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        \Laravel\Socialite\SocialiteServiceProvider::class,
    ])
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
