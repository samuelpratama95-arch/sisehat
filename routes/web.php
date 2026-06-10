<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AsesmenController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EntryFormController;
use App\Http\Controllers\SiSehatDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showLogin']);
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/entryformkaryawan', [EntryFormController::class, 'employeeForm'])->name('entryform.employee');
Route::post('/entryformkaryawan/submit', [EntryFormController::class, 'submitEmployee'])->name('entryform.employee.submit');

Route::get('/success', function () {
    return view('success');
})->name('success');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/analysis', [AnalyticsController::class, 'analysis'])->name('analysis');
    Route::get('/insights', [AnalyticsController::class, 'insights'])->name('insights');
    Route::get('/datatables', [AnalyticsController::class, 'datatables'])->name('datatables');

    Route::get('/entryform', [EntryFormController::class, 'ownerForm'])->name('entryform.owner');
    Route::post('/entryform/submit', [EntryFormController::class, 'submitOwner'])->name('entryform.owner.submit');

});

Route::get('/asesmen-dataset', [AsesmenController::class, 'index'])->name('asesmen.dataset');

Route::get('/sisehat/analisis-faktor/{id_umkm}', [SiSehatDashboardController::class, 'showAnalisisFaktor'])
     ->name('sisehat.analisis.faktor');
