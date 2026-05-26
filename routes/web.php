<?php

use App\Http\Controllers\Auth\Login;
use App\Http\Controllers\Auth\Logout;
use App\Http\Controllers\Auth\Register;
use App\Http\Controllers\ChirpController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BannedWordController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Public Home
|--------------------------------------------------------------------------
*/
Route::get('/', [ChirpController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::view('/register', 'auth.register')
    ->middleware('guest')
    ->name('register');

Route::post('/register', Register::class)
    ->middleware('guest');

Route::view('/login', 'auth.login')
    ->middleware('guest')
    ->name('login');

Route::post('/login', Login::class)
    ->middleware('guest');

Route::post('/logout', Logout::class)
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'force.password.change'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Chirps
    |--------------------------------------------------------------------------
    */
    Route::post('/chirps', [ChirpController::class, 'store']);

    Route::get('/chirps/{chirp}/edit', [ChirpController::class, 'edit']);

    Route::put('/chirps/{chirp}', [ChirpController::class, 'update']);

    Route::delete('/chirps/{chirp}', [ChirpController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | Admin Area
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Admin Dashboard
        |--------------------------------------------------------------------------
        */
        Route::get('/admin', [AdminController::class, 'dashboard']);

        /*
        |--------------------------------------------------------------------------
        | User Management
        |--------------------------------------------------------------------------
        */
        Route::patch(
            '/admin/users/{user}/toggle-admin',
            [AdminController::class, 'toggleAdmin']
        );

        Route::get(
            '/admin/users/{user}/password',
            [AdminController::class, 'editPassword']
        );

        Route::patch(
            '/admin/users/{user}/password',
            [AdminController::class, 'updatePassword']
        );

        Route::patch(
            '/admin/users/{user}/toggle-active',
            [AdminController::class, 'toggleActive']
        );

        Route::delete(
            '/admin/users/{user}',
            [AdminController::class, 'deleteUser']
        );

        // Restore User
        Route::patch(
            '/admin/users/{id}/restore',
            [AdminController::class, 'restoreUser']
        );

        /*
        |--------------------------------------------------------------------------
        | Banned Words
        |--------------------------------------------------------------------------
        */
        Route::post(
            '/admin/banned-words',
            [BannedWordController::class, 'store']
        );

        Route::delete(
            '/admin/banned-words/{word}',
            [BannedWordController::class, 'destroy']
        );

        Route::get(
            '/admin/banned-words/{word}/edit',
            [BannedWordController::class, 'edit']
        );

        Route::patch(
            '/admin/banned-words/{word}',
            [BannedWordController::class, 'update']
        );
    });

    /*
    |--------------------------------------------------------------------------
    | Change Password
    |--------------------------------------------------------------------------
    */
    Route::get('/change-password', function () {

        return view('auth.change-password');

    });

    Route::post('/change-password', function (Request $request) {

        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $user = \App\Models\User::find(auth()->id());

        $user->update([
            'password' => bcrypt($request->password),
            'must_change_password' => false,
        ]);

        return redirect('/')
            ->with('success', 'Password updated!');
    });
});