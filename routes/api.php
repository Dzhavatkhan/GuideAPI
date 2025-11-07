<?php

use App\Http\Controllers\Api\BuildingController;
use App\Http\Controllers\Api\OrganizationController;
use App\Http\Controllers\Api\ActivityController;
use Illuminate\Support\Facades\Route;

Route::middleware('api.key')->group(function () {
    // Здания
    Route::get('/buildings', [BuildingController::class, 'index']);
    
    // Организации
    Route::get('/organizations', [OrganizationController::class, 'index']);
    Route::get('/organizations/{id}', [OrganizationController::class, 'show']);
    Route::get('/organizations/building/{buildingId}', [OrganizationController::class, 'getByBuilding']);
    Route::get('/organizations/activity/{activityId}', [OrganizationController::class, 'getByActivity']);
    
    // Деятельности
    Route::get('/activities/tree', [ActivityController::class, 'tree']);
});