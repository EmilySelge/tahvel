<?php

use App\Http\Controllers\TahvelCookieController;
use Illuminate\Support\Facades\Http;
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

        $tasksdata = $user->tahvelTasks();

        $studiesdata = $user->tahvelStudies();

        $calendardata = $user->tahvelCalendar();

     

        // Fetch Estonian stats data
        $response = Http::post('https://andmed.stat.ee/api/v1/et/stat/IA001', [
            'query' => [
                [
                    'code' => 'Kaubagrupp',
                    'selection' => [
                        'filter' => 'item',
                        'values' => ['1','2','3','4','5','6','7','8','9','10','11','12','13']
                    ]
                ]
            ],
            'response' => ['format' => 'csv']
        ]);

        // Parse CSV response
        $statsData = [];
        $lines = explode("\n", trim($response->body()));
        $header = str_getcsv(array_shift($lines));

        foreach ($lines as $line) {
                if (empty(trim($line))) continue;
                $row = str_getcsv($line);
                $statsData[] = array_combine($header, $row);
            }

            return Inertia::render('Dashboard', [
                'userdata' => $userdata,
                'journals' => $journaldata,
                'tasks' => $tasksdata,
                'study' => $studiesdata,
                'calendar' => $calendardata,
                'statsData' => $statsData
    
            ]);
        })->name('dashboard');

    Route::put('save-tahvel-cookie', TahvelCookieController::class)->name('save-tahvel-cookie');

});



require __DIR__.'/settings.php';
require __DIR__.'/auth.php';