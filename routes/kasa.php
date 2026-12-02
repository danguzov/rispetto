<?php

use App\Http\Middleware\EnsureKasaGuest;
use App\Http\Middleware\EnsureKasaUser;
use App\Livewire\Kasa\Board;
use App\Livewire\Kasa\Login;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureKasaGuest::class)->group(function (): void {
    Route::get('/prijava', Login::class)->name('kasa.login');
});

Route::middleware(EnsureKasaUser::class)->group(function (): void {
    Route::get('/kasa', Board::class)->name('kasa.home');
});
