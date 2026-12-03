<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VillaBookingController;
use App\Http\Controllers\VillasController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    $preferred = $request->session()->get('locale');

    if (! is_string($preferred) || ! array_key_exists($preferred, config('locales'))) {
        $preferred = str_starts_with((string) $request->header('Accept-Language'), 'en')
            ? 'en'
            : config('app.locale');
    }

    return redirect()->route('home', ['locale' => $preferred]);
})->name('home.redirect');

Route::prefix('{locale}')->group(function () {
    Route::get('/', HomeController::class)->name('home');

    Route::get('villas', [VillasController::class, 'index'])->name('villas.index');
    Route::get('villas/{unit:slug}', [VillasController::class, 'show'])->name('villas.show');

    Route::middleware('throttle:villa-availability')->group(function () {
        Route::post('villas/{unit:slug}/quote', [VillaBookingController::class, 'quote'])->name('villas.quote');
        Route::get('villas/{unit:slug}/availability', [VillaBookingController::class, 'availability'])->name('villas.availability');
    });

    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });

    require __DIR__.'/settings.php';
});
