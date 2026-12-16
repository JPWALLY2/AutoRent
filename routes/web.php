
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RentalController;

// guest: somente usuários não autenticados podem acessar o login
Route::middleware('guest')->group(function () {

    Route::get('/', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        // throttle:5,1: limita as tentativas de login a cinco por minuto
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// auth: somente usuários autenticados podem acessar o dashboard
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    Route::resource('cars', CarController::class)
        ->except(['show']);

    Route::resource('customers', CustomerController::class);

    Route::get('/rentals', [RentalController::class, 'index'])
        ->name('rentals.index');

    Route::get('/rentals/create', [RentalController::class, 'create'])
        ->name('rentals.create');

    Route::post('/rentals', [RentalController::class, 'store'])
        ->name('rentals.store');

    Route::get('/rentals/{rental}', [RentalController::class, 'show'])
        ->name('rentals.show');

    Route::post('/rentals/{rental}/return', [RentalController::class, 'returnRental'])
        ->name('rentals.return');

    Route::post('/rentals/{rental}/cancel', [RentalController::class, 'cancel'])
        ->name('rentals.cancel');
});

Route::get('/teste-cookie', function () {
    return response()->json([
        'teste' => 'AutoRent',
    ])->withCookie(cookie(
        'teste_autorent',
        '123456',
        10
    ));
});

Route::get('/diagnostico-autorent', function () {
    $arquivo = null;
    $linha = null;

    $jaEnviouHeaders = headers_sent($arquivo, $linha);

    return response()->json([
        'headers_sent' => $jaEnviouHeaders,
        'arquivo' => $arquivo,
        'linha' => $linha,
        'session_driver' => config('session.driver'),
    ])->header('X-AutoRent-Teste', 'OK')
        ->cookie('teste_autorent', '123456', 10);
});
