<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| URUTAN ITU PENTING! (BACA DARI ATAS KE BAWAH)
|--------------------------------------------------------------------------
*/

// 1. Rute SPESIFIK (Wajib ditaruh PALING ATAS)
// Biar kata "create" gak dianggap sebagai ID tiket
Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');

// 2. Rute WILDCARD / Parameter (Baru ditaruh DI BAWAHNYA)
// {ticket} bakal nangkep angka ID (misal: /tickets/1)
Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
Route::put('/tickets/{ticket}', [TicketController::class, 'update'])->name('tickets.update');


// --- Rute Standar Lainnya ---

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

use App\Http\Controllers\ChatbotController;

// Jalur buat ngirim pesan ke AI
Route::post('/chatbot/send', [ChatbotController::class, 'sendChat'])->name('chatbot.send');