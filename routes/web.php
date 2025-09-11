<?php

use App\Http\Controllers\TahvelCookieController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function() {

    Route::get('dashboard', function () {

        $user = auth()->user();


        $userdata = $user->tahvelUser();

        if (! $userdata) {
            $user->update(['tahvel_cookie' => null]);
        } 

        $journaldata = $user->tahvelJournals();

        return Inertia::render('Dashboard', [
            'userdata' => $userdata,
            'journals' => $journaldata

        ]);

    })->name('dashboard');

    Route::put('save-tahvel-cookie', TahvelCookieController::class)->name('save-tahvel-cookie');

});



require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
