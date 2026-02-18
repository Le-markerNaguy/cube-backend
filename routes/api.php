<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PlatController;
use App\Http\Controllers\Api\MobileMoneyController;
use App\Http\Controllers\Api\PanierController;
use App\Http\Controllers\Api\PlatPersonnaliseController;
use App\Http\Controllers\Api\CommandeController;
use App\Http\Controllers\Api\AdminCommandeController;
use App\Http\Controllers\Api\AdminDashboardController;
use App\Models\Plat;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public routes - No authentication required
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/menu', function () {
    return Plat::where('is_active', true)
        ->with('variations')
        ->get();
});
Route::post('/mobilemoney/callback', [MobileMoneyController::class, 'callback'])
    ->name('mobilemoney.callback');

// Protected routes - Require authentication
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/notifications', function (Request $request) {
        return $request->user()->notifications;
    });
    
    // Cart routes
    Route::prefix('cart')->group(function () {
        Route::get('/', [PanierController::class, 'index']);
        Route::post('/add-dish', [PanierController::class, 'addPlat']);
        Route::post('/add-customized-dish', [PanierController::class, 'addPlatPersonnalise']);
        Route::prefix('line')->group(function () {
            Route::patch('/{id}', [PanierController::class, 'updateQuantite']);
            Route::delete('/{id}', [PanierController::class, 'destroy']);
        });
    });
    
    // Orders
    Route::post('/orders', [CommandeController::class, 'store']);
    
    // Customized dish
    Route::post('/customized-dish', [PlatPersonnaliseController::class, 'store']);
});

// Plats CRUD - Role-based permissions
Route::middleware(['auth:sanctum', 'permission:view plats'])
    ->get('/plats', [PlatController::class, 'index']);

Route::middleware(['auth:sanctum', 'permission:create plats'])
    ->post('/plats', [PlatController::class, 'store']);

Route::middleware(['auth:sanctum', 'permission:edit plats'])
    ->put('/plats/{id}', [PlatController::class, 'update']);

Route::middleware(['auth:sanctum', 'permission:delete plats'])
    ->delete('/plats/{id}', [PlatController::class, 'destroy']);

// Admin routes - Super admin only
Route::middleware(['auth:sanctum', 'role:admin|superadmin'])->prefix('admin')->group(function () {
    // Admin orders
    Route::prefix('orders')->group(function () {
        Route::get('/', [AdminCommandeController::class, 'index']);
        Route::get('/{id}', [AdminCommandeController::class, 'show']);
        Route::patch('/{id}/status', [AdminCommandeController::class, 'updateStatut']);
    });
    
    // Stats
    Route::get('/stats/dashboard', [AdminDashboardController::class, 'dashboard']);
});
