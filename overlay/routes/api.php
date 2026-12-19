<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\RentalController;
use App\Models\Category;
use App\Http\Controllers\Admin\AdminEquipmentController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminRentalController;
use App\Http\Controllers\PaymentController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/equipment', [EquipmentController::class, 'index']);
Route::get('/equipment/{equipment}', [EquipmentController::class, 'show']);
Route::get('/categories', fn () => Category::orderBy('name')->get());

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (\Illuminate\Http\Request $r) => $r->user());
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/rentals', [RentalController::class, 'mine']);
    Route::post('/rentals', [RentalController::class, 'store']);
    Route::post('/rentals/{rental}/pay', [PaymentController::class, 'store']);
    Route::patch('/rentals/{rental}/cancel', [RentalController::class, 'cancel']);
});

Route::middleware(['auth:sanctum', EnsureAdmin::class])->prefix('admin')->group(function () {
    Route::apiResource('equipment', AdminEquipmentController::class)->except('show');
    Route::get('/rentals', [AdminRentalController::class, 'index']);
    Route::patch('/rentals/{rental}', [AdminRentalController::class, 'update']);
    Route::patch('/payments/{payment}/paid', [AdminPaymentController::class, 'markPaid']);
});
