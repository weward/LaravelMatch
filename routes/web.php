<?php

use App\Http\Controllers\Inbox\InboxController;
use App\Http\Controllers\Inbox\MessageController;
use App\Http\Controllers\Profiles\ProfileController;
use App\Models\Inbox;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::bind('user', function ($id) {
    return User::with(['profile'])->findOrFail($id);
});

Route::bind('inbox', function ($id) {
    return Inbox::findOrFail($id);
});

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('profiles')->name('profiles.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::get('/{user}', [ProfileController::class, 'show'])->name('show');
        Route::post('/{user}/message', [ProfileController::class, 'sendMessage'])->name('sendmessage');
    });

    Route::prefix('inbox')->name('inbox.')->group(function () {
        Route::get("/", [InboxController::class, 'index'])->name('index');
        Route::get("/{inbox}", [InboxController::class, 'show'])->name('show');
        Route::prefix('/{inbox}/messages')->name('messages.')->group(function () {
            Route::post("/", [MessageController::class, 'store'])->name('store');
        });
    });
});

require __DIR__ . '/settings.php';
