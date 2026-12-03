<?php
use App\Http\Controllers\{AuthController, CustomerController, DashboardController, NasabahController, PetugasController, ProfileController, ReportController, TransactionController, WasteTypeController};
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Semua role yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'password'])->name('profile.password');
});

// Portal nasabah
Route::middleware(['auth', RoleMiddleware::class . ':nasabah'])->prefix('portal')->group(function () {
    Route::get('/', [NasabahController::class, 'dashboard'])->name('nasabah.dashboard');
    Route::get('/riwayat', [NasabahController::class, 'riwayat'])->name('nasabah.riwayat');
    Route::get('/riwayat/{transaction}', [NasabahController::class, 'show'])->name('nasabah.riwayat.show');
});

// Admin & petugas
Route::middleware(['auth', RoleMiddleware::class . ':admin,petugas'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/transaksi/input', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transaksi', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transaksi/export', [TransactionController::class, 'export'])->name('transactions.export');
    Route::get('/transaksi/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::get('/nasabah/cari', [CustomerController::class, 'search'])->name('customers.search');
    Route::post('/nasabah/cepat', [CustomerController::class, 'quickStore'])->name('customers.quick');

    Route::get('/master', fn () => redirect()->route('master.sampah'))->name('master');
    Route::get('/master/sampah', [WasteTypeController::class, 'index'])->name('master.sampah');
    Route::post('/master/sampah', [WasteTypeController::class, 'store'])->name('waste.store');
    Route::put('/master/sampah/{waste}', [WasteTypeController::class, 'update'])->name('waste.update');
    Route::delete('/master/sampah/{waste}', [WasteTypeController::class, 'destroy'])->name('waste.destroy');

    Route::get('/master/nasabah', [CustomerController::class, 'index'])->name('master.nasabah');
    Route::post('/master/nasabah', [CustomerController::class, 'store'])->name('customer.store');
    Route::put('/master/nasabah/{customer}', [CustomerController::class, 'update'])->name('customer.update');
    Route::delete('/master/nasabah/{customer}', [CustomerController::class, 'destroy'])->name('customer.destroy');

    Route::get('/master/petugas', [PetugasController::class, 'index'])->name('master.petugas');
    Route::post('/master/petugas', [PetugasController::class, 'store'])->name('petugas.store');
    Route::delete('/master/petugas/{user}', [PetugasController::class, 'destroy'])->name('petugas.destroy');

    Route::get('/laporan', [ReportController::class, 'index'])->name('reports');
});
