<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AspirationController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\AdminController;
use App\Models\Aspiration;

// Welcome Page (Landing)
Route::get('/', function () {
    // Show stats and 3 most upvoted resolved/recent aspirations
    $stats = [
        'pending' => Aspiration::where('status', 'pending')->count(),
        'proses' => Aspiration::where('status', 'proses')->count(),
        'selesai' => Aspiration::where('status', 'selesai')->count(),
    ];
    $recentAspirations = Aspiration::withCount('upvotes')
        ->where('is_anonymous', false)
        ->orderBy('upvotes_count', 'desc')
        ->limit(3)
        ->get();

    return view('welcome', compact('stats', 'recentAspirations'));
})->name('welcome');

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [AspirationController::class, 'index'])->name('dashboard');

    // Aspirations
    Route::get('/aspirations/create', [AspirationController::class, 'create'])->name('aspirations.create');
    Route::post('/aspirations', [AspirationController::class, 'store'])->name('aspirations.store');
    Route::get('/aspirations/{id}', [AspirationController::class, 'show'])->name('aspirations.show');

    // Upvote
    Route::post('/aspirations/{id}/upvote', [AspirationController::class, 'toggleUpvote'])->name('aspirations.upvote');

    // Comments
    Route::post('/aspirations/{id}/comment', [CommentController::class, 'store'])->name('comments.store');

    // Admin & Staff Routes
    Route::middleware([\App\Http\Middleware\EnsureUserIsStaffOrAdmin::class])->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::post('/admin/aspirations/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.aspirations.status');
    });
});
