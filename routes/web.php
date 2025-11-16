<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EmployeeAuthController;
use App\Http\Controllers\Api\ManageEmployeeTicketsController;
//  employee routes
Route::prefix('employee')->group(function () {
    // Employee authentication routes
    Route::post('/login', [EmployeeAuthController::class, 'login']);
    Route::post('/logout', [EmployeeAuthController::class, 'logout'])->middleware('auth:api');
    // Employee ticket management routes
    Route::middleware('auth:api')->prefix('/Tickets')->group(function () {
        Route::get('/get_my_tickets', [ManageEmployeeTicketsController::class, 'get_my_tickets']);
        Route::get('/add_notes_for_tickets', [ManageEmployeeTicketsController::class, '/add_notes_for_tickets']);
        Route::put('/{id}/update-status', [ManageEmployeeTicketsController::class, 'updateTicketStatus']);
        Route::post('/send_notify', [ManageEmployeeTicketsController::class, 'send_notify']);
    });
});
//  admin routes
Route::prefix('admin')->group(function () {
   Route::get('get_all_tickets', [ManageEmployeeTicketsController::class, 'get_all_tickets']);
   Route::prefix('users')->group(function () {
       Route::get('/index', [ManageEmployeeTicketsController::class, 'get_all_users']);
       Route::post('/create', [ManageEmployeeTicketsController::class, 'create_user']);
       Route::put('/update', [ManageEmployeeTicketsController::class, 'update_user']);
       Route::delete('/delete', [ManageEmployeeTicketsController::class, 'delete_user']);
   });
   Route::prefix('roles-permissions')->group(function () {
       Route::get('/index', [ManageEmployeeTicketsController::class, 'get_all_roles']);
       Route::post('/create', [ManageEmployeeTicketsController::class, 'create_role']);
       Route::put('/update', [ManageEmployeeTicketsController::class, 'update_role']);
       Route::delete('/delete', [ManageEmployeeTicketsController::class, 'delete_role']);
   });
   Route::get('reports', [ManageEmployeeTicketsController::class, 'generate_reports']); 
   Route::get('show_logs_statistics', [ManageEmployeeTicketsController::class, 'show_logs_statistics']); 
});
