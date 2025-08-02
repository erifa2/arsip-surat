<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LetterController;
use App\Http\Controllers\Staff\StaffLetterController;
use App\Http\Controllers\UserLetterController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth:sanctum', config('jetstream.auth_session')])->group(function () {
    
    // Dashboard Routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Admin & Staff Routes (Full Access)
    Route::middleware(['role:admin,staff'])->group(function () {
        
        // User Management (Admin & Staff)
        Route::resource('users', UserController::class);
        Route::get('/users/{user}/change-role', [UserController::class, 'changeRole'])->name('users.change-role');
        Route::post('/users/{user}/change-role', [UserController::class, 'changeRole']);
        Route::get('/users-by-role', [UserController::class, 'getUsersByRole'])->name('users.by-role');
        Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        
        // Category Management (Admin & Staff)
        Route::resource('categories', CategoryController::class);
        Route::get('/categories/reset-filters', [CategoryController::class, 'resetFilters'])->name('categories.reset-filters');
        Route::post('/categories/bulk-delete', [CategoryController::class, 'bulkDelete'])->name('categories.bulk-delete');
        Route::get('/categories/export', [CategoryController::class, 'export'])->name('categories.export');
        
        // Letter Management (Full CRUD for Admin & Staff)
        Route::resource('letters', LetterController::class);
        Route::get('/letters/{letter}/download', [LetterController::class, 'download'])->name('letters.download');
        Route::get('/letters/export/pdf', [LetterController::class, 'exportPdf'])->name('letters.export.pdf');
        Route::get('/letters/export/excel', [LetterController::class, 'exportExcel'])->name('letters.export.excel');
        
    });

    // Staff Specific Routes (Staff Letter Management)
    Route::middleware(['role:admin,staff'])->prefix('staff')->name('staff.')->group(function () {
        
        Route::resource('letters', StaffLetterController::class);
        Route::get('/letters/{letter}/download', [StaffLetterController::class, 'download'])->name('letters.download');
        Route::patch('/letters/{letter}/status', [StaffLetterController::class, 'updateStatus'])->name('letters.update-status');
        Route::patch('/letters/{letter}/priority', [StaffLetterController::class, 'updatePriority'])->name('letters.update-priority');
        Route::post('/letters/bulk-action', [StaffLetterController::class, 'bulkAction'])->name('letters.bulk-action');
        Route::get('/letters-by-category', [StaffLetterController::class, 'getByCategory'])->name('letters.by-category');
        
    });

    // User Routes (Read Only) - Updated and Complete
    Route::middleware(['role:user,staff,admin'])->prefix('user')->name('user.')->group(function () {
        
        // Main letter routes
        Route::get('/letters', [UserLetterController::class, 'index'])->name('letters.index');
        Route::get('/letters/{letter}', [UserLetterController::class, 'show'])->name('letters.show');
        Route::get('/letters/{letter}/download', [UserLetterController::class, 'download'])->name('letters.download');
        
        // Filter and search routes
        Route::get('/letters-by-category', [UserLetterController::class, 'getByCategory'])->name('letters.by-category');
        Route::get('/letters-search', [UserLetterController::class, 'search'])->name('letters.search');
        Route::get('/letters-recent', [UserLetterController::class, 'recent'])->name('letters.recent');
        
        // Letters by type and priority
        Route::get('/letters/type/{type}', [UserLetterController::class, 'byType'])->name('letters.by-type');
        Route::get('/letters/priority/{priority}', [UserLetterController::class, 'byPriority'])->name('letters.by-priority');
        
        // Statistics
        Route::get('/letters-stats', [UserLetterController::class, 'getStats'])->name('letters.stats');
        
    });

    // Profile Routes (All authenticated users)
    Route::get('/profile', [UserController::class, 'profile'])->name('users.profile');
    Route::patch('/profile', [UserController::class, 'updateProfile'])->name('users.update-profile');
    
    // API Routes for AJAX
    Route::prefix('api')->name('api.')->group(function () {
        
        // Letters API
        Route::get('/letters/search', [LetterController::class, 'search'])->name('letters.search');
        Route::get('/letters/by-category/{category}', [LetterController::class, 'getByCategory'])->name('letters.by-category');
        
        // User Letters API (for AJAX calls)
        Route::middleware(['role:user,staff,admin'])->group(function () {
            Route::get('/user/letters/search', [UserLetterController::class, 'search'])->name('user.letters.search');
            Route::get('/user/letters/by-category', [UserLetterController::class, 'getByCategory'])->name('user.letters.by-category');
            Route::get('/user/letters/stats', [UserLetterController::class, 'getStats'])->name('user.letters.stats');
        });
        
        // Categories API
        Route::get('/categories', function () {
            return response()->json(\App\Models\Category::all());
        })->name('categories.all');
        
        // Users API
        Route::get('/users/by-role/{role}', [UserController::class, 'getUsersByRole'])->name('users.by-role');
        
    });

});

// Public Routes (if needed)
Route::get('/public/letters', function () {
    // Public letters view (if needed)
    $letters = \App\Models\Letter::with(['category'])
        ->where('status', 'published') // Add published status if needed
        ->latest()
        ->paginate(10);
    
    return view('public.letters', compact('letters'));
})->name('public.letters');

Route::get('/public/letters/{letter}', function (\App\Models\Letter $letter) {
    // Public letter detail (if needed)
    if ($letter->status !== 'published') {
        abort(404);
    }
    
    return view('public.letters.show', compact('letter'));
})->name('public.letters.show');