<?php

use App\Http\Controllers\BufferController;
use App\Http\Controllers\IndustriController;
use App\Http\Controllers\KecamatanController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PermukimanController;
use Illuminate\Support\Facades\Route;

use function Pest\Laravel\post;

// Route::get('/', function () {
//     return view('welcome');
// })->name('home');

Route::get('/', [PageController::class, 'landingpage'])->name('home');

Route::get('/peta', [PageController::class, 'peta'])
    ->middleware(['auth', 'verified'])
    ->name('peta');

Route::get('/insight', [PageController::class, 'insight'])->name('insight');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

// routes/web.php
Route::get('/geojson-industri', [IndustriController::class, 'geojson'])
    ->name('geojson_industri');

Route::get('/geojson-permukiman', [PermukimanController::class, 'geojson'])
    ->name('geojson_permukiman');

Route::get('/geojson-kecamatan', [KecamatanController::class, 'geojson'])
    ->name('geojson_kecamatan');

Route::get('/geojson/buffer500', [BufferController::class, 'buffer500'])
    ->name('geojson_buffer_500m');

Route::get('/geojson/buffer1000', [BufferController::class, 'buffer1000'])
    ->name('geojson_buffer_1000m');

Route::get('/geojson/buffer3000', [BufferController::class, 'buffer3000'])
    ->name('geojson_buffer_3000m');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__ . '/settings.php';