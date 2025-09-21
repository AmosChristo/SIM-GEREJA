<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\EventPublicController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\Frontend\PendaftaranJemaatController;
use App\Http\Controllers\JemaatController;
use App\Http\Controllers\WartaJemaatController as WartaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\WartaJemaatController;
use App\Http\Controllers\EventJemaatController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/wartas', [WartaJemaatController::class, 'index'])->name('frontend.warta');

/*
|--------------------------------------------------------------------------
| Event Publik (bisa diakses semua orang)
|--------------------------------------------------------------------------
*/
Route::get('/events', [EventPublicController::class, 'index'])->name('public.events.index');
Route::get('/events/{event}', [EventPublicController::class, 'show'])->name('public.events.show');
Route::post('/events/{event}/register', [EventPublicController::class, 'register'])->name('public.events.register');

/*
|--------------------------------------------------------------------------
| Pendaftaran Event Publik
|--------------------------------------------------------------------------
*/
Route::get('/pendaftaran-event/{event}', [PublicRegistrationController::class, 'eventForm']);
Route::post('/pendaftaran-event/{event}', [PublicRegistrationController::class, 'storeEvent']);

/*
|--------------------------------------------------------------------------
| Event Jemaat (hanya untuk user login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // form daftar event jemaat
    Route::get('/event/{event}/daftar', [EventJemaatController::class, 'daftar'])->name('event.jemaat.daftar');
    // simpan pendaftaran event jemaat
    Route::post('/event/{event}/daftar', [EventJemaatController::class, 'storeDaftar'])->name('event.jemaat.store');
});

/*
|--------------------------------------------------------------------------
| Jemaat Resource
|--------------------------------------------------------------------------
*/
Route::resource('jemaat', JemaatController::class);

/*
|--------------------------------------------------------------------------
| Warta Jemaat
|--------------------------------------------------------------------------
*/
Route::get('/wartas', [WartaJemaatController::class, 'index'])->name('warta.index');
Route::get('/wartas/{id}', [WartaJemaatController::class, 'show'])->name('warta.show');

/*
|--------------------------------------------------------------------------
| Pendaftaran Jemaat
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/pendaftaran-jemaat', [PendaftaranJemaatController::class, 'create'])
        ->name('frontend.pendaftaran');

    Route::post('/pendaftaran-jemaat', [PendaftaranJemaatController::class, 'store'])
        ->name('frontend.pendaftaran.store');
});

Route::delete('/event/{event}/daftar/{id}', [EventJemaatController::class, 'destroy'])
    ->name('event.jemaat.destroy');

Route::get('/search-jemaat', [JemaatController::class, 'search'])->name('jemaat.search');



/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
