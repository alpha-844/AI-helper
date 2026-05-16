<?php

use App\Http\Controllers\FixtureController;
use App\Http\Controllers\FixtureApiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\StandingsController;
use App\Http\Controllers\StandingsApiController;
use App\Http\Controllers\PredictionApiController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;


// Public home page
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/leaderboard', [LeaderboardController::class, 'getLeaderboard'])->name('leaderboard.index');

Route::get('/fixtures', [FixtureController::class, 'index'])->name('fixtures.index');

// API (JSON) – make it public, no auth required for viewing fixtures
Route::get('/api/fixtures', [FixtureApiController::class, 'index']);


Route::middleware('auth')->group(function () {
    
    // Authenticated routes
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
    Route::get('/predictions/fixture/{apiFixtureId}', [PredictionController::class, 'show'])
        ->whereNumber('apiFixtureId')
        ->name('predictions.show');

    Route::get('/my-predictions', [PredictionController::class, 'myPredictions'])->name('predictions.my');

    // API endpoints (JSON) – same domain, session-based auth
    Route::prefix('api')->group(function () {
        Route::get('/predictions', [PredictionApiController::class, 'index']);
        Route::get('/fixtures/{apiFixtureId}', [PredictionApiController::class, 'getFixture'])
            ->whereNumber('apiFixtureId');
        Route::post('/predictions', [PredictionApiController::class, 'store'])->name('predictions.store');
        Route::delete('/predictions/{apiFixtureId}', [PredictionApiController::class, 'destroy'])
            ->whereNumber('apiFixtureId');
        Route::post('/predictions/recalc', [PredictionApiController::class, 'recalculate'])->name('predictions.recalc');
    });

    // Profile routes (Member 9)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.show');
    //Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes — protected by auth + admin middleware (Member 9)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
});


// Test-login helper (development only)
Route::get('/test-login/{userId}', function ($userId) {
    $user = \App\Models\User::find($userId);
    if (!$user) {
        return "User ID {$userId} not found. Run seeders.";
    }
    Auth::login($user);
    return redirect('/my-predictions');
})->whereNumber('userId');


Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

Route::get('/api/standings', [StandingsApiController::class, 'getStandings']);

Route::get('/standings', [StandingsController::class, 'index'])->name('standings.index');


require __DIR__ . '/auth.php';
