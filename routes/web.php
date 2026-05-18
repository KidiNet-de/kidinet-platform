<?php

use App\Livewire\Child\Dashboard;
use App\Livewire\Child\Login;
use App\Models\ChildProfile;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('lander.index');
})->name('home');

Route::view('/lander', 'lander.index')->name('lander');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('net', 'dashboard')->name('dashboard');
    Route::redirect('dashboard', 'net'); // Redirect old dashboard to /net

    Route::prefix('parent')->name('parent.')->group(function () {
        // Children Management
        Route::view('children', 'parent.children.index')->name('children.index');
        Route::get('children/{child}/settings', function (ChildProfile $child) {
            return view('parent.children.settings', ['child' => $child]);
        })->name('children.settings');
        Route::get('children/{child}/activity', function (ChildProfile $child) {
            return view('parent.children.activity', ['child' => $child]);
        })->name('children.activity');

        // Security
        Route::view('security/parent-codes', 'parent.security.parent-codes')->name('security.parent-codes');
    });
});

// Child Sandbox Routes
Route::prefix('child')->name('child.')->group(function () {
    Route::get('login', Login::class)->name('login');
    Route::get('dashboard', Dashboard::class)->name('dashboard');
});

require __DIR__.'/settings.php';
