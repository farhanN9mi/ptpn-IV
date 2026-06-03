<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', fn () => redirect('/admin/login'));

Route::get('/nota/{path}', function (string $path) {
    abort_unless(auth()->check(), 403);

    $filePath = 'nota-masuk/' . $path;
    abort_unless(Storage::disk('local')->exists($filePath), 404);

    return response()->file(Storage::disk('local')->path($filePath));
})->where('path', '.*')->middleware('auth');
