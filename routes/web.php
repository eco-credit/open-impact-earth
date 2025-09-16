<?php

use App\Http\Controllers\Admin\ClientOwnerController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DataManagementController;
use App\Http\Controllers\OutputController;
use App\Http\Controllers\LandAreaController;
use App\Http\Controllers\ShowImpactReportController;
use App\Http\Controllers\Users\LandManagerController;
use App\Http\Controllers\Users\SystemUserController;
use App\Livewire\AccountComponent;
use App\Livewire\ImpactReportComponent;
use App\Livewire\ComplianceComponent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, 'showLoginForm']);

Auth::routes();

Route::middleware(['auth', 'role.control:deny,COMPLIANCE_ANALYST'])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::get('/', [ClientOwnerController::class, 'index'])->name('admin.client-owners.index');
    });

    Route::resource('outputs', OutputController::class)
        ->only(['index', 'show']);

    Route::resource('outputs.land-managers', LandManagerController::class)
        ->only(['show']);

    Route::resource('system-users', SystemUserController::class)
        ->only(['index']);

    Route::resource('data-management', DataManagementController::class)
        ->only(['index']);
    
    Route::resource('land-areas', LandAreaController::class)
        ->only(['edit', 'update']);

    Route::get('/account', AccountComponent::class)->name('account');
    Route::get('{output}/impact-report', ImpactReportComponent::class)->name('impact-report');
    Route::get('{output}/impact-report/show', ShowImpactReportController::class)->name('impact-report.show');
});

Route::middleware(['auth', 'role.control:allow,COMPLIANCE_ANALYST'])->group(function () {
    Route::get('/compliance-dashboard', ComplianceComponent::class)->name('compliance');
});
