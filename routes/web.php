<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocsController; 
Route::get('/', function () {
    return view('welcome');
});

// ✅ Route untuk dokumentasi sistem
Route::get('/docs/{slug?}', [DocsController::class, 'show'])
    ->where('slug', '.*')
    ->name('docs');

// tetap panggil route dari prezet (blog system)
require __DIR__.'/prezet.php';
