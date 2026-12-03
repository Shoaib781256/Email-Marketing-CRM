<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CampaignReportController;
use App\Http\Controllers\CrmDirectoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmailCampaignController;
use App\Http\Controllers\EmailTemplateController;
use App\Http\Controllers\ScheduledCampaignController;
use App\Http\Controllers\TeamUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRM Directory (Contacts, Leads, Suppressions)
    Route::middleware('permission:contacts.manage')->prefix('crm')->group(function () {
        Route::get('/contacts', [CrmDirectoryController::class, 'contacts'])->name('crm.contacts');
        Route::post('/contacts', [CrmDirectoryController::class, 'storeContact'])->name('crm.contacts.store');
        Route::post('/contacts/{contact}/toggle-unsubscribe', [CrmDirectoryController::class, 'toggleContactUnsubscribe'])->name('crm.contacts.toggle-unsubscribe');

        Route::get('/leads', [CrmDirectoryController::class, 'leads'])->name('crm.leads');
        Route::post('/leads', [CrmDirectoryController::class, 'storeLead'])->name('crm.leads.store');

        Route::get('/suppressions', [CrmDirectoryController::class, 'suppressions'])->name('crm.suppressions');
        Route::post('/suppressions', [CrmDirectoryController::class, 'storeSuppression'])->name('crm.suppressions.store');
        Route::delete('/suppressions/{suppression}', [CrmDirectoryController::class, 'destroySuppression'])->name('crm.suppressions.destroy');
    });

    // Email Templates (2.1)
    Route::middleware('permission:templates.manage')->prefix('templates')->group(function () {
        Route::get('/', [EmailTemplateController::class, 'index'])->name('templates.index');
        Route::get('/create', [EmailTemplateController::class, 'create'])->name('templates.create');
        Route::post('/', [EmailTemplateController::class, 'store'])->name('templates.store');
        Route::post('/upload-image', [EmailTemplateController::class, 'uploadImage'])->name('templates.upload-image');
        Route::get('/{template}/edit', [EmailTemplateController::class, 'edit'])->name('templates.edit');
        Route::put('/{template}', [EmailTemplateController::class, 'update'])->name('templates.update');
        Route::get('/{template}/preview', [EmailTemplateController::class, 'preview'])->name('templates.preview');
        Route::post('/{template}/send-test', [EmailTemplateController::class, 'sendTest'])->name('templates.send-test');
        Route::post('/{template}/toggle-archive', [EmailTemplateController::class, 'toggleArchive'])->name('templates.toggle-archive');
        Route::delete('/{template}', [EmailTemplateController::class, 'destroy'])->name('templates.destroy');
    });

    // Email Campaigns & Bulk Queue Sending (2.2 & 2.3)
    Route::middleware('permission:campaigns.manage')->prefix('campaigns')->group(function () {
        Route::get('/', [EmailCampaignController::class, 'index'])->name('campaigns.index');
        Route::get('/create', [EmailCampaignController::class, 'create'])->name('campaigns.create');
        Route::post('/', [EmailCampaignController::class, 'store'])->name('campaigns.store');
        Route::get('/{campaign}/edit', [EmailCampaignController::class, 'edit'])->name('campaigns.edit');
        Route::put('/{campaign}', [EmailCampaignController::class, 'update'])->name('campaigns.update');
        Route::get('/{campaign}/preview', [EmailCampaignController::class, 'preview'])->name('campaigns.preview');
        Route::post('/{campaign}/send-test', [EmailCampaignController::class, 'sendTest'])->name('campaigns.send-test');

        Route::middleware('permission:campaigns.send')->group(function () {
            Route::post('/{campaign}/send-now', [EmailCampaignController::class, 'sendNow'])->name('campaigns.send-now');
            Route::post('/{campaign}/pause', [EmailCampaignController::class, 'pause'])->name('campaigns.pause');
            Route::post('/{campaign}/resume', [EmailCampaignController::class, 'resume'])->name('campaigns.resume');
            Route::post('/{campaign}/cancel', [EmailCampaignController::class, 'cancel'])->name('campaigns.cancel');
            Route::post('/{campaign}/retry-failed', [EmailCampaignController::class, 'retryFailed'])->name('campaigns.retry-failed');
        });
    });

    // Scheduled Campaigns (2.4)
    Route::middleware('permission:campaigns.schedule')->prefix('scheduled-campaigns')->group(function () {
        Route::get('/', [ScheduledCampaignController::class, 'index'])->name('scheduled.index');
        Route::post('/', [ScheduledCampaignController::class, 'store'])->name('scheduled.store');
        Route::post('/{campaign}/reschedule', [ScheduledCampaignController::class, 'reschedule'])->name('scheduled.reschedule');
        Route::post('/{campaign}/cancel', [ScheduledCampaignController::class, 'cancel'])->name('scheduled.cancel');
        Route::post('/process-due', [ScheduledCampaignController::class, 'processDue'])->name('scheduled.process-due');
    });

    // Campaign History & Reports (2.5)
    Route::middleware('permission:reports.view')->prefix('reports')->group(function () {
        Route::get('/', [CampaignReportController::class, 'index'])->name('reports.index');
        Route::get('/{campaign}', [CampaignReportController::class, 'show'])->name('reports.show');
    });

    // Team Users (Admin only)
    Route::prefix('team-users')->group(function () {
        Route::get('/', [TeamUserController::class, 'index'])->name('team.index');
        Route::post('/', [TeamUserController::class, 'store'])->name('team.store');
        Route::post('/{user}/toggle-active', [TeamUserController::class, 'toggleActive'])->name('team.toggle-active');
    });
});
