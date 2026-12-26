<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Pasien\PasienPoliController;
use App\Http\Controllers\Admin\{
    AdminDashboardController,
    PoliController,
    DokterController,
    PasienController,
    ObatController,
    JadwalPeriksaController
};

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->role) {
            'admin'  => redirect()->route('admin.dashboard'),
            'dokter' => redirect()->route('dokter.dashboard'),
            'pasien' => redirect()->route('pasien.dashboard'),
            default  => redirect()->route('login'),
        };
    }

    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Manajemen Poli
        Route::resource('poli', PoliController::class);

        // Manajemen Dokter
        Route::resource('dokter', DokterController::class);

        // Manajemen Pasien
        Route::resource('pasien', PasienController::class);

        // Manajemen Obat
        Route::resource('obat', ObatController::class);

        // Manajemen Jadwal Periksa
        Route::resource('jadwal-periksa', JadwalPeriksaController::class);

        Route::get('/export/{type}/excel', [ExportController::class, 'excel'])
            ->whereIn('type', ['dokter', 'pasien', 'obat'])
            ->name('export.excel');

        Route::get('/export/{type}/pdf', [ExportController::class, 'pdf'])
            ->whereIn('type', ['dokter', 'pasien', 'obat'])
            ->name('export.pdf');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    });

/*
|--------------------------------------------------------------------------
| DOKTER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:dokter'])
    ->prefix('dokter')
    ->name('dokter.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('dokter.dashboard');
        })->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    });

/*
|--------------------------------------------------------------------------
| PASIEN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:pasien'])
    ->prefix('pasien')
    ->name('pasien.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('pasien.dashboard');
        })->name('dashboard');

        Route::get('/daftar-poli', [PasienPoliController::class, 'index'])->name('daftar');
        Route::post('/daftar-poli', [PasienPoliController::class, 'submit'])->name('daftar.submit');
        Route::get('/riwayat-poli', [PasienPoliController::class, 'history'])->name('riwayat');
        Route::get('/riwayat-poli/{daftarPoli}', [PasienPoliController::class, 'show'])->name('riwayat.show');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    });
