<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Landing\HomeController;
use App\Http\Controllers\Landing\EventController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminEventController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminParticipantController;
use App\Http\Controllers\Landing\RegistrationController;

// Rute Halaman Depan (Landing Page)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/event', [EventController::class, 'index'])->name('event.index');
Route::get('/event/{id}', [HomeController::class, 'show'])->name('landing.event.show');

// Rute Login, Register, & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Admin (Terkunci Hanya untuk Role Admin)
Route::prefix('admin')->middleware('admin')->group(function () {
Route::get('/', [DashboardController::class, 'index'])->name('admin.index');
Route::get('/event', [AdminEventController::class, 'index'])->name('admin.event');
Route::resource('admin-events', AdminEventController::class);
Route::get('/category', [AdminCategoryController::class, 'index'])->name('admin.category');
Route::resource('admin-categories', AdminCategoryController::class);
Route::get('/participant', [AdminParticipantController::class, 'index'])->name('admin.participant');
Route::delete('/participant/{id}', [AdminParticipantController::class, 'destroy'])->name('admin.participant.destroy');
});

// Rute Pendaftaran & Tiket Saya (Wajib Login)
Route::middleware('auth')->group(function () {
Route::post('/event/{id}/register', [RegistrationController::class, 'store'])->name('event.register');
Route::get('/my-tickets', [RegistrationController::class, 'myTickets'])->name('my.tickets');
Route::post('/my-tickets/{id}/pay-success', [RegistrationController::class, 'paySuccess'])->name('my.tickets.pay_success');

});