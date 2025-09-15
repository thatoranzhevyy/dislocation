<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\OAuthController;
use App\Http\Controllers\ImportController;
use App\Models\Dislocation;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware('unauthorized')->group(function () {
  Route::get('/', fn() => Inertia::render('Welcome'))->name('home');
  Route::get('/auth/google', [OAuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
  Route::get('/auth/google/callback', [OAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

Route::middleware('auth')->group(function () {
  Route::middleware('verification')->group(function () {
    Route::get('dashboard', fn() => Inertia::render('Dashboard'))->name('dashboard');
    Route::get('/dislocation/imports/create', [ImportController::class, 'create'])->name('dislocation_imports_create');
    Route::post('/dislocation/imports', [ImportController::class, 'store'])->name('dislocation_imports_store');


    Route::get('/dislocation', function () {
      $dislocations = Dislocation::all();
      return Inertia::render('dislocation/Index', [
        'dislocations' => $dislocations,
      ]);
    })->name('dislocation');
    Route::middleware('admin')->group(function () {

      Route::get('/users', [UserController::class, 'index'])->name('users');
      Route::get('/users/audit', [UserController::class, 'auditAll'])->name('users_audit');
      Route::put('/users/{user}/toggle-verify', [UserController::class, 'toggleVerify'])->name('users-toggle-verify');
    });
    require __DIR__ . '/settings.php';
  });

  Route::get('verification', fn() => Inertia::render('Verification'))->name('verification');
  Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
