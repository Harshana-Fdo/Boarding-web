<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\BoardingController;
use App\Models\BoardingRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', function (Request $request) {
    $search = $request->query('search');
    $location = $request->query('location');
    $gender = $request->query('gender');

    $query = BoardingRoom::query();

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('title', 'like', '%' . $search . '%')
              ->orWhere('description', 'like', '%' . $search . '%');
        });
    }

    if ($location && $location != 'All Locations') {
        $query->where('location', 'like', '%' . $location . '%');
    }

    if ($gender && $gender != 'Anyone') {
        $query->where('gender', $gender);
    }

    $latestAds = $query->latest()->get();

    return view('welcome', compact('latestAds'));
});

// 2. Google Login Routes
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.callback');


Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        $userId = Auth::id();
        $myAds = BoardingRoom::where('user_id', $userId)->latest()->get();
        $adCount = $myAds->count();

        return view('dashboard', compact('myAds', 'adCount'));
    })->name('dashboard');


    Route::get('/boarding/create', [BoardingController::class, 'create'])->name('boarding.create');
    Route::post('/boarding/store', [BoardingController::class, 'store'])->name('boarding.store');
    Route::get('/boarding/edit/{id}', [BoardingController::class, 'edit'])->name('boarding.edit');
    Route::put('/boarding/update/{id}', [BoardingController::class, 'update'])->name('boarding.update');
    Route::delete('/boarding/delete/{id}', [BoardingController::class, 'destroy'])->name('boarding.destroy');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/boarding/view/{id}', [BoardingController::class, 'show'])->name('boarding.show');

require __DIR__.'/auth.php';
