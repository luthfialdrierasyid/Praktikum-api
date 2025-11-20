<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\FakultasController;
use App\Http\Controllers\ProdiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->middleware('auth')->name('welcome');

// Route dashboard hanya untuk admin
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'isAdmin'])
    ->name('dashboard');

// Setelah login
Route::get('/home', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('dashboard');
    }
    return redirect()->route('welcome');
})->middleware('auth');

Route::get('/data', [DataController::class, 'index'])->middleware('auth')->name('data');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->middleware('auth')->name('profile.index');
    Route::put('/profile/update', [ProfileController::class, 'update'])->middleware('auth')->name('profile.update');
    Route::put('/profile/update-password', [ProfileController::class, 'updatePassword'])->middleware('auth')->name('profile.updatePassword');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('auth.login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login.post');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'create'])->name('auth.register');
Route::post('/register', [RegisterController::class, 'store'])->name('auth.register.store');

Route::middleware(['auth'])->group(function () {
    Route::get('/fakultas', [FakultasController::class, 'index'])->middleware('auth')->name('fakultas.index');
});
Route::get('/fakultas/edit/{id}', [FakultasController::class, 'edit'])->middleware('auth')->name('fakultas.edit');
Route::resource('fakultas', FakultasController::class);
Route::get('/fakultas/create', [FakultasController::class, 'create'])->middleware('auth')->name('fakultas.create');
Route::post('/fakultas/store', [FakultasController::class, 'store'])->middleware('auth')->name('fakultas.store');
Route::post('/update/namafakultas', [FakultasController::class, 'update'])->middleware('auth')->name('update.namafakultas');
Route::post('/update/kodefakultas', [FakultasController::class, 'update'])->middleware('auth')->name('update.kodefakultas');

Route::middleware(['auth'])->group(function () {
    Route::get('/prodi', [ProdiController::class, 'index'])->middleware('auth')->name('prodi.index');
});
Route::get('/prodi/create', [ProdiController::class, 'create'])->middleware('auth')->name('prodi.create');
Route::post('/prodi/post', [ProdiController::class, 'store'])->middleware('auth')->name('prodi.post');
Route::post('/update/prodi', [ProdiController::class, 'prodiupdate'])->middleware('auth')->name('prodi.prodiupdate');
Route::post('/update/kaprodi', [ProdiController::class, 'kaprodiupdate'])->name('prodi.kaprodiupdate');
Route::get('/prodi/edit', [ProdiController::class, 'edit'])->middleware('auth')->name('prodi.edit');
Route::resource('prodi', ProdiController::class);

Route::get('/get-kaprodi/{id}', [ProdiController::class, 'getKaprodi'])->middleware('auth')->name('getKaprodi');