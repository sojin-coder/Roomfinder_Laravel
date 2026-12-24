<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\AdminController;

// ================= PUBLIC =================
Route::get('/view', [HomeController::class, 'viewpage'])->name('viewpage');
Route::get('/welcome', [HomeController::class, 'welcome'])->name('welcome');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');
Route::get('/info', [HomeController::class, 'info'])->name('info');

// ================= AUTH =================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ================= STUDENT =================
Route::middleware('auth')->group(function () {
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites');
    Route::post('/rooms/{room}/favorite', [FavoriteController::class, 'toggle'])->name('favorite.toggle');
});

// ================= OWNER =================
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/', [OwnerController::class, 'dashboard'])->name('dashboard');

    Route::get('/rooms/create', [OwnerController::class, 'create'])->name('rooms.create');
    Route::post('/rooms', [OwnerController::class, 'store'])->name('rooms.store');

    Route::get('/rooms/{room}/edit', [OwnerController::class, 'edit'])->name('rooms.edit');
    Route::put('/rooms/{room}', [OwnerController::class, 'update'])->name('rooms.update');
    Route::delete('/rooms/{room}', [OwnerController::class, 'destroy'])->name('rooms.destroy');

    Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');

    Route::post('/rooms/{room}/images', [OwnerController::class, 'uploadImage'])->name('rooms.images');
    Route::delete('/rooms/{room}/images/{image}', [OwnerController::class, 'deleteImage'])->name('rooms.images.destroy');

    // ✅ Owner notifications (ពេល Admin approve/reject)
    Route::get('/notifications', [OwnerController::class, 'notifications'])->name('notifications');
    Route::patch('/notifications/{id}/read', [OwnerController::class, 'markAsRead'])->name('notifications.read');
    Route::patch('/notifications/read-all', [OwnerController::class, 'markAllRead'])->name('notifications.readAll');
});

// ================= ADMIN =================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::patch('/rooms/{room}/approve', [AdminController::class, 'approve'])->name('approve');
    Route::patch('/rooms/{room}/reject', [AdminController::class, 'reject'])->name('reject');

    // ✅ Settings
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');

    // ✅ Notifications
    Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications');
    Route::patch('/notifications/{id}/read', [AdminController::class, 'markAsRead'])->name('notifications.read');
    Route::patch('/notifications/read-all', [AdminController::class, 'markAllRead'])->name('notifications.readAll');
});