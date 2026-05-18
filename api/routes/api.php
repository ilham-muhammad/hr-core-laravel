<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HrCore\ChangeRequestController;
use App\Http\Controllers\Api\HrCore\DashboardController;
use App\Http\Controllers\Api\HrCore\DocumentController;
use App\Http\Controllers\Api\HrCore\EmployeeController;
use App\Http\Controllers\Api\HrCore\LifecycleController;
use App\Http\Controllers\Api\HrCore\MasterDataController;
use App\Http\Controllers\Api\HrCore\OrganizationController;
use App\Http\Controllers\Api\HrCore\PositionController;
use Illuminate\Support\Facades\Route;

// Public auth
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware(['auth:sanctum', 'unit.scope'])->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    Route::prefix('hr-core')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->middleware('hrcore.permission:dashboard.view');

        Route::get('/employees', [EmployeeController::class, 'index'])
            ->middleware('hrcore.permission:hrcore.employee.view');
        Route::get('/employees/{id}', [EmployeeController::class, 'show'])
            ->middleware('hrcore.permission:hrcore.employee.view');
        Route::post('/employees', [EmployeeController::class, 'store'])
            ->middleware('hrcore.permission:hrcore.employee.create');
        Route::put('/employees/{id}', [EmployeeController::class, 'update'])
            ->middleware('hrcore.permission:hrcore.employee.update');
        Route::delete('/employees/{id}', [EmployeeController::class, 'destroy'])
            ->middleware('hrcore.permission:hrcore.employee.delete');
        Route::post('/employees/{id}/sync', [EmployeeController::class, 'sync'])
            ->middleware('hrcore.permission:hrcore.employee.sync');

        Route::get('/organization', [OrganizationController::class, 'index'])
            ->middleware('hrcore.permission:hrcore.org_unit.view');
        Route::get('/organization/tree', [OrganizationController::class, 'tree'])
            ->middleware('hrcore.permission:hrcore.org_unit.view');
        Route::get('/organization/{id}', [OrganizationController::class, 'show'])
            ->middleware('hrcore.permission:hrcore.org_unit.view');
        Route::post('/organization', [OrganizationController::class, 'store'])
            ->middleware('hrcore.permission:hrcore.org_unit.create');
        Route::put('/organization/{id}', [OrganizationController::class, 'update'])
            ->middleware('hrcore.permission:hrcore.org_unit.update');
        Route::delete('/organization/{id}', [OrganizationController::class, 'destroy'])
            ->middleware('hrcore.permission:hrcore.org_unit.delete');

        Route::get('/positions', [PositionController::class, 'index'])
            ->middleware('hrcore.permission:hrcore.position.view');
        Route::get('/positions/{id}', [PositionController::class, 'show'])
            ->middleware('hrcore.permission:hrcore.position.view');
        Route::post('/positions', [PositionController::class, 'store'])
            ->middleware('hrcore.permission:hrcore.position.create');
        Route::put('/positions/{id}', [PositionController::class, 'update'])
            ->middleware('hrcore.permission:hrcore.position.update');
        Route::delete('/positions/{id}', [PositionController::class, 'destroy'])
            ->middleware('hrcore.permission:hrcore.position.delete');

        Route::get('/lifecycle-events', [LifecycleController::class, 'index'])
            ->middleware('hrcore.permission:hrcore.lifecycle.view');
        Route::post('/lifecycle-events', [LifecycleController::class, 'store'])
            ->middleware('hrcore.permission:hrcore.lifecycle.create');
        Route::post('/lifecycle-events/{id}/submit', [LifecycleController::class, 'submit'])
            ->middleware('hrcore.permission:hrcore.lifecycle.approve');
        Route::post('/lifecycle-events/{id}/approve', [LifecycleController::class, 'approve'])
            ->middleware('hrcore.permission:hrcore.lifecycle.approve');
        Route::post('/lifecycle-events/{id}/reject', [LifecycleController::class, 'reject'])
            ->middleware('hrcore.permission:hrcore.lifecycle.approve');
        Route::post('/lifecycle-events/{id}/apply', [LifecycleController::class, 'apply'])
            ->middleware('hrcore.permission:hrcore.lifecycle.approve');

        Route::get('/documents', [DocumentController::class, 'index'])
            ->middleware('hrcore.permission:hrcore.document.view');
        Route::post('/documents', [DocumentController::class, 'store'])
            ->middleware('hrcore.permission:hrcore.document.create');
        Route::get('/documents/{id}/download', [DocumentController::class, 'download'])
            ->middleware('hrcore.permission:hrcore.document.view');
        Route::post('/documents/{id}/verify', [DocumentController::class, 'verify'])
            ->middleware('hrcore.permission:hrcore.document.verify');
        Route::post('/documents/{id}/reject', [DocumentController::class, 'reject'])
            ->middleware('hrcore.permission:hrcore.document.verify');

        Route::get('/change-requests', [ChangeRequestController::class, 'index'])
            ->middleware('hrcore.permission:hrcore.change_request.view');
        Route::post('/change-requests', [ChangeRequestController::class, 'store'])
            ->middleware('hrcore.permission:hrcore.change_request.create');
        Route::get('/change-requests/{id}', [ChangeRequestController::class, 'show'])
            ->middleware('hrcore.permission:hrcore.change_request.view');
        Route::put('/change-requests/{id}', [ChangeRequestController::class, 'update'])
            ->middleware('hrcore.permission:hrcore.change_request.update');
        Route::post('/change-requests/{id}/submit', [ChangeRequestController::class, 'submit'])
            ->middleware('hrcore.permission:hrcore.change_request.submit');
        Route::post('/change-requests/{id}/review', [ChangeRequestController::class, 'review'])
            ->middleware('hrcore.permission:hrcore.change_request.review');
        Route::post('/change-requests/{id}/approve', [ChangeRequestController::class, 'approve'])
            ->middleware('hrcore.permission:hrcore.change_request.approve');
        Route::post('/change-requests/{id}/reject', [ChangeRequestController::class, 'reject'])
            ->middleware('hrcore.permission:hrcore.change_request.reject');
        Route::post('/change-requests/{id}/apply', [ChangeRequestController::class, 'apply'])
            ->middleware('hrcore.permission:hrcore.change_request.apply');

        Route::get('/master-data', [MasterDataController::class, 'index'])
            ->middleware('hrcore.permission:hrcore.master_data.view');
        Route::post('/master-data', [MasterDataController::class, 'store'])
            ->middleware('hrcore.permission:hrcore.master_data.create');
        Route::put('/master-data/{id}', [MasterDataController::class, 'update'])
            ->middleware('hrcore.permission:hrcore.master_data.update');
        Route::delete('/master-data/{id}', [MasterDataController::class, 'destroy'])
            ->middleware('hrcore.permission:hrcore.master_data.delete');
    });
});