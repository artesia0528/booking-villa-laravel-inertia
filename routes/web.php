<?php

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
    Route::inertia('/', 'Welcome')->name('home');

    Route::middleware(['auth', 'verified'])->group(function () {
        Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    });

    require __DIR__.'/settings.php';
});
