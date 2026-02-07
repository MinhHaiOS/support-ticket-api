<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/**
 * PHPDoc documentation route.
 * Serves the generated PHPDoc HTML documentation.
 */
Route::get('/php-document/{any?}', function (?string $any = null) {
    $basePath = public_path('php-document');

    // Default to index.html
    if (empty($any)) {
        $any = 'index.html';
    }

    $filePath = $basePath . '/' . $any;

    // Security: prevent directory traversal
    $realBasePath = realpath($basePath);
    $realFilePath = realpath($filePath);

    if ($realFilePath === false || ! str_starts_with($realFilePath, $realBasePath)) {
        abort(404);
    }

    if (! file_exists($filePath)) {
        abort(404, 'PHPDoc not generated. Run: php tools/phpDocumentor.phar -d app -t public/php-document');
    }

    $mimeTypes = [
        'html' => 'text/html',
        'css' => 'text/css',
        'js' => 'application/javascript',
        'json' => 'application/json',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
        'eot' => 'application/vnd.ms-fontobject',
    ];

    $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
    $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';

    return response()->file($filePath, [
        'Content-Type' => $mimeType,
    ]);
})->where('any', '.*');
