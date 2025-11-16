<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ClientAuthController;
use App\Http\Controllers\Api\ManageClientTicketsController;
use App\Http\Controllers\ComplaintController;

Route::prefix('/client')->group(function () {
    Route::post('/register', [ClientAuthController::class, 'register']);
    Route::post('/send_verification_code', [ClientAuthController::class, 'sendVerificationCode']);
    Route::post('/verify_email', [ClientAuthController::class, 'verifyEmail']);
    Route::post('/login', [ClientAuthController::class, 'login']);
    Route::post('/forget_password', [ClientAuthController::class, 'forgetPassword']);
    Route::middleware(['auth:sanctum', 'api'])->group(function () {
        Route::post('/reset_password', [ClientAuthController::class, 'resetPassword']);
        Route::post('/logout', [ClientAuthController::class, 'logout']);
        // Complaints routes
        Route::prefix('/complaints')->group(function () {
            Route::post('/create', [ComplaintController::class, 'createcomplaint']);
            Route::get('/{id}', [ComplaintController::class, 'getTicket']);
            Route::get('/getallmytickets', [ComplaintController::class, 'getAllMyTickets']);
            Route::put('/{id}', [ComplaintController::class, 'updateTicket']);
            Route::delete('/{id}', [ComplaintController::class, 'deleteTicket']);
        });
        // Notifications routes
        Route::prefix('Notifications')->group(function () {
            Route::get('/getall', [ClientAuthController::class, 'getAllNotifications']);
            Route::post('/markasread/{id}', [ClientAuthController::class, 'markAsRead']);
        });
    });
});
