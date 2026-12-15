<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrigadeController;
use App\Http\Controllers\BrigadeObjectController;
use App\Http\Controllers\BrigadeUserController;
use App\Http\Controllers\ConstructionObjectController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\WorkTypeController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/authorization', [AuthController::class, 'user_login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/registration', [AuthController::class, 'user_register'])->middleware('admin');
    Route::post('/logout', [AuthController::class, 'user_logout']);
    Route::get('/me', [AuthController::class, 'user_info']);

    Route::get('/construction-objects', [ConstructionObjectController::class, 'construction_objects_list']);
    Route::post('/construction-objects/store', [ConstructionObjectController::class, 'construction_object_addform'])->middleware('admin');
    Route::get('/construction-objects/{construction_object}', [ConstructionObjectController::class, 'construction_object_edit']);
    Route::post('/construction-objects/{construction_object}', [ConstructionObjectController::class, 'construction_object_editform'])->middleware('admin');
    Route::delete('/construction-objects/{construction_object}', [ConstructionObjectController::class, 'construction_object_delete'])->middleware('admin');

    Route::get('/work-types', [WorkTypeController::class, 'work_types_list']);
    Route::post('/work-types/store', [WorkTypeController::class, 'work_type_addform'])->middleware('admin');
    Route::get('/work-types/{work_type}', [WorkTypeController::class, 'work_type_edit']);
    Route::post('/work-types/{work_type}', [WorkTypeController::class, 'work_type_editform'])->middleware('admin');
    Route::delete('/work-types/{work_type}', [WorkTypeController::class, 'work_type_delete'])->middleware('admin');

    Route::get('/materials', [MaterialController::class, 'materials_list']);
    Route::post('/materials/store', [MaterialController::class, 'material_addform'])->middleware('admin');
    Route::get('/materials/{material}', [MaterialController::class, 'material_edit']);
    Route::post('/materials/{material}', [MaterialController::class, 'material_editform'])->middleware('admin');
    Route::delete('/materials/{material}', [MaterialController::class, 'material_delete'])->middleware('admin');

    Route::get('/brigades', [BrigadeController::class, 'index']);
    Route::post('/brigades', [BrigadeController::class, 'store'])->middleware('admin');
    Route::get('/brigades/{brigade}', [BrigadeController::class, 'show']);
    Route::put('/brigades/{brigade}', [BrigadeController::class, 'update'])->middleware('admin');
    Route::delete('/brigades/{brigade}', [BrigadeController::class, 'destroy'])->middleware('admin');
    Route::put('/users/{user}/brigade', [BrigadeUserController::class, 'attach'])->middleware('admin');
    Route::delete('/users/{user}/brigade', [BrigadeUserController::class, 'detach'])->middleware('admin');
    Route::post('/construction-objects/{construction_object}/brigades', [BrigadeObjectController::class, 'attach'])->middleware('admin');
    Route::delete('/construction-objects/{construction_object}/brigade', [BrigadeObjectController::class, 'detach'])->middleware('admin');
});
