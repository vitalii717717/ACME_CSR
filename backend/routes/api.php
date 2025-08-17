<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminCampaignController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminAuditController;
use App\Http\Controllers\Admin\AdminHealthController;
use App\Http\Controllers\Admin\AdminFinanceController;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/auth/check-exists', [AuthController::class, 'checkUserExists'])->middleware('auth:sanctum');
Route::get('/auth/user', [AuthController::class, 'me'])->middleware('custom.auth');
Route::put('/auth/profile', [AuthController::class, 'updateProfile'])->middleware(['auth:sanctum', 'check.user.exists']);
Route::get('/auth/profile/donations', [AuthController::class, 'getUserDonations'])->middleware(['auth:sanctum', 'check.user.exists']);
Route::get('/auth/profile/campaigns', [AuthController::class, 'getUserCampaigns'])->middleware(['auth:sanctum', 'check.user.exists']);
Route::get('/auth/notifications', [AuthController::class, 'getNotifications'])->middleware(['auth:sanctum', 'check.user.exists']);
Route::patch('/auth/notifications/{notification}/read', [AuthController::class, 'markNotificationAsRead'])->middleware(['auth:sanctum', 'check.user.exists']);
Route::get('/auth/notification-preferences', [AuthController::class, 'getNotificationPreferences'])->middleware(['auth:sanctum', 'check.user.exists']);
Route::put('/auth/notification-preferences', [AuthController::class, 'updateNotificationPreferences'])->middleware(['auth:sanctum', 'check.user.exists']);

Route::middleware(['auth:sanctum', 'check.user.exists', 'check.suspension'])->group(function () {
    // Campaigns + Donations
    Route::get('/campaigns', [CampaignController::class, 'index']);
    Route::get('/campaigns/discover', [CampaignController::class, 'discover']); // Public discovery endpoint
    Route::post('/campaigns', [CampaignController::class, 'store']);
    Route::get('/campaigns/{campaign}', [CampaignController::class, 'show']);
    Route::patch('/campaigns/{campaign}', [CampaignController::class, 'update']);
    Route::delete('/campaigns/{campaign}', [CampaignController::class, 'destroy']);
    Route::patch('/campaigns/{campaign}/toggle', [CampaignController::class, 'toggle']);
    Route::get('/campaigns/{campaign}/summary', [CampaignController::class, 'summary']);
    Route::get('/campaigns/{campaign}/donations', [DonationController::class, 'indexForCampaign']);
    Route::post('/campaigns/{campaign}/donations', [DonationController::class, 'store']);
    Route::get('/donations/me', [DonationController::class, 'myDonations']);

    // File Uploads
    Route::post('/upload/campaign-image', [UploadController::class, 'campaignImage']);
    Route::post('/upload/avatar', [UploadController::class, 'avatar']);

    // Dashboard
    Route::get('/dashboard/donations/summary', [DashboardController::class, 'myDonationSummary']);
    Route::get('/dashboard/departments/leaderboard', [DashboardController::class, 'departmentLeaderboard']);
    Route::get('/dashboard/contributors/top', [DashboardController::class, 'topContributors']);
    Route::get('/dashboard/campaigns/recommended', [DashboardController::class, 'recommendedCampaigns']);
    Route::get('/dashboard/debug/donations', [DashboardController::class, 'debugDonations']);
    Route::get('/dashboard/activity/recent', [DashboardController::class, 'recentActivity']);

    // Admin
    Route::middleware(['auth:sanctum', 'check.user.exists', 'can:admin'])->group(function () {
        Route::get('/admin/overview', [AdminDashboardController::class, 'overview']);
        Route::get('/admin/users', [AdminUserController::class, 'index']);
        Route::patch('/admin/users/{user}', [AdminUserController::class, 'update']);
        Route::delete('/admin/users', [AdminUserController::class, 'destroy']);
        Route::get('/admin/campaigns', [AdminCampaignController::class, 'index']);
        Route::get('/admin/campaigns/overview', [AdminCampaignController::class, 'overview']);
        Route::patch('/admin/campaigns/{campaign}/status', [AdminCampaignController::class, 'updateStatus']);
        Route::patch('/admin/campaigns/bulk-status', [AdminCampaignController::class, 'bulkUpdateStatus']);
        Route::delete('/admin/campaigns', [AdminCampaignController::class, 'destroy']);
        Route::get('/admin/settings', [AdminSettingsController::class, 'index']);
        Route::patch('/admin/settings', [AdminSettingsController::class, 'upsert']);
        Route::get('/admin/audits', [AdminAuditController::class, 'index']);
        Route::get('/admin/health', [AdminHealthController::class, 'status']);
        Route::get('/admin/finance/summary', [AdminFinanceController::class, 'summary']);
        Route::get('/admin/finance/export.csv', [AdminFinanceController::class, 'exportCsv']);
    });
});
