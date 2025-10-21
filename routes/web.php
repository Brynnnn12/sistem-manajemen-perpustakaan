<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Home Routes
Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/books', [HomeController::class, 'books'])->name('home.books');
Route::post('/borrow-book/{buku}', [HomeController::class, 'borrowBook'])->middleware('auth')->name('borrow.book');


Route::prefix('dashboard')->middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/my-borrowings', [DashboardController::class, 'myBorrowings'])->name('my-borrowings');
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings.index');
    Route::put('/settings', [DashboardController::class, 'updateSettings'])->name('settings.update');
    Route::resource('todos', TodoController::class);

    // Library Management Routes
    Route::resource('kategoris', KategoriController::class);
    Route::resource('bukus', BukuController::class);
    Route::resource('members', MemberController::class)->only(['index', 'show', 'edit', 'update']);
    Route::resource('peminjamans', PeminjamanController::class)->except(['edit', 'update']);
    Route::post('peminjamans/{peminjaman}/return', [PeminjamanController::class, 'return'])->name('peminjamans.return');

    Route::resource('dendas', DendaController::class)->only(['index', 'show']);
    Route::post('dendas/{denda}/mark-as-paid', [DendaController::class, 'markAsPaid'])->name('dendas.mark-as-paid');
    Route::get('dendas/statistics', [DendaController::class, 'statistics'])->name('dendas.statistics');
    Route::get('members/{member}/outstanding-penalties', [DendaController::class, 'memberOutstanding'])->name('members.outstanding-penalties');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__ . '/auth.php';
