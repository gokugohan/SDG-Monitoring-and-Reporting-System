<?php

use App\Livewire\Admin\IndicatorCategoryForm;
use App\Livewire\Admin\IndicatorCategoryList;
use App\Livewire\Admin\IndicatorCategoryShow;
use App\Livewire\Admin\IndicatorStatusForm;
use App\Livewire\Admin\IndicatorStatusList;
use App\Livewire\Admin\IndicatorStatusShow;
use App\Livewire\Admin\IndicatorDataSourceForm;
use App\Livewire\Admin\IndicatorDataSourceList;
use App\Livewire\Admin\MunicipalityForm;
use App\Livewire\Admin\MunicipalityList;
use App\Livewire\Admin\MunicipalityShow;
use App\Livewire\Admin\OrganizationShow;
use App\Livewire\Admin\UserShow;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Livewire\Public\PublicSdgOverview;
use App\Livewire\Public\PublicSdgDetail;
use App\Livewire\Public\PublicIndicatorDetail;
use App\Livewire\Public\MunicipalityDetail;
use App\Livewire\Public\SearchIndicators;
use App\Livewire\Public\IndicatorMap;
use App\Livewire\Admin\AdminDashboard;
use App\Livewire\Admin\SdgList;
use App\Livewire\Admin\SdgForm;
use App\Livewire\Admin\IndicatorList;
use App\Livewire\Admin\IndicatorForm;
use App\Livewire\Admin\DataPointList;
use App\Livewire\Admin\DataPointForm;
use App\Livewire\Admin\OrganizationList;
use App\Livewire\Admin\OrganizationForm;
use App\Livewire\Admin\UserManagement;
use App\Livewire\Admin\UserForm;
use App\Livewire\Admin\DataApprovalQueue;
use App\Livewire\Admin\DataImport;
use App\Livewire\Admin\ImportHistoryList;
use App\Livewire\Admin\ImportBatchShow;
use App\Livewire\Admin\RecentDataList;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ImportTemplateController;
use App\Http\Controllers\ApiDocumentationController;
use App\Livewire\Shared\NotificationsList;
use App\Livewire\Contributor\ContributorDashboard;
use App\Livewire\Contributor\DataEntry;
use App\Livewire\Contributor\SubmissionStatus;

// Public Routes (No Authentication Required)
Route::get('/', PublicSdgOverview::class)->name('home');
Route::get('/sdgs/{sdg}', PublicSdgDetail::class)->name('public.sdgs.detail');
Route::get('/indicators/{indicator}', PublicIndicatorDetail::class)->name('public.indicators.show');
Route::get('/municipalities/{municipalityId}', MunicipalityDetail::class)->name('public.municipalities.show');
Route::get('/search', SearchIndicators::class)->name('public.search');
Route::get('/map/{indicator?}', IndicatorMap::class)->name('public.map');

// API Documentation
Route::get('/api/docs', ApiDocumentationController::class)->name('api.docs');

// Language Switcher
Route::get('/locale/{lang}', function ($lang) {
    if (in_array($lang, ['en', 'pt'])) {
        session(['locale' => $lang]);
    }
    return redirect()->back();
})->name('locale.switch');

// Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Notifications
    Route::get('/notifications', NotificationsList::class)->name('notifications');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('console')->name('console.')->group(function () {
    Route::get('/', AdminDashboard::class)->name('dashboard');

    // SDG Management
    Route::get('/sdgs', SdgList::class)->name('sdgs.index');
    Route::get('/sdgs/create', SdgForm::class)->name('sdgs.create');
    Route::get('/sdgs/{sdgId}/edit', SdgForm::class)->name('sdgs.edit');

    // Indicator Management
    Route::get('/indicators', IndicatorList::class)->name('indicators.index');
    Route::get('/indicators/create', IndicatorForm::class)->name('indicators.create');
    Route::get('/indicators/{indicatorId}/edit', IndicatorForm::class)->name('indicators.edit');

    // Indicator Category Registry
    Route::get('/categories', IndicatorCategoryList::class)->name('indicator-categories.index');
    Route::get('/categories/create', IndicatorCategoryForm::class)->name('indicator-categories.create');
    Route::get('/categories/{categoryId}', IndicatorCategoryShow::class)->name('indicator-categories.show');
    Route::get('/categories/{categoryId}/edit', IndicatorCategoryForm::class)->name('indicator-categories.edit');

    // Indicator Status Registry
    Route::get('/statuses', IndicatorStatusList::class)->name('indicator-statuses.index');
    Route::get('/statuses/create', IndicatorStatusForm::class)->name('indicator-statuses.create');
    Route::get('/statuses/{statusId}', IndicatorStatusShow::class)->name('indicator-statuses.show');
    Route::get('/statuses/{statusId}/edit', IndicatorStatusForm::class)->name('indicator-statuses.edit');

    // Municipality Registry
    Route::get('/municipalities', MunicipalityList::class)->name('municipalities.index');
    Route::get('/municipalities/create', MunicipalityForm::class)->name('municipalities.create');
    Route::get('/municipalities/{municipalityId}', MunicipalityShow::class)->name('municipalities.show');
    Route::get('/municipalities/{municipalityId}/edit', MunicipalityForm::class)->name('municipalities.edit');

    // Data Source Registry
    Route::get('/sources', IndicatorDataSourceList::class)->name('indicator-data-sources.index');
    Route::get('/sources/create', IndicatorDataSourceForm::class)->name('indicator-data-sources.create');
    Route::get('/sources/{sourceId}/edit', IndicatorDataSourceForm::class)->name('indicator-data-sources.edit');

    // Data Point Management
    Route::get('/indicators/{indicatorId}/data-points', DataPointList::class)->name('indicators.data-points');
    Route::get('/indicators/{indicatorId}/data-points/create', DataPointForm::class)->name('data-points.create');
    Route::get('/indicators/{indicatorId}/data-points/{dataPointId}/edit', DataPointForm::class)->name('data-points.edit');

    // Organization Management
    Route::get('/organizations', OrganizationList::class)->name('organizations.index');
    Route::get('/organizations/create', OrganizationForm::class)->name('organizations.create');
    Route::get('/organizations/{organizationId}', OrganizationShow::class)->name('organizations.show');
    Route::get('/organizations/{organizationId}/edit', OrganizationForm::class)->name('organizations.edit');

    // User Management
    Route::get('/users', UserManagement::class)->name('users.index');
    Route::get('/users/create', UserForm::class)->name('users.create');
    Route::get('/users/{userId}', UserShow::class)->name('users.show');
    Route::get('/users/{userId}/edit', UserForm::class)->name('users.edit');

    // Recent Data (all measurements, newest first, regardless of source)
    Route::get('/recent-data', RecentDataList::class)->name('recent-data');

    // Data Approval
    Route::get('/data-approval', DataApprovalQueue::class)->name('data-approval');

    // Data Import
    Route::get('/import-data', DataImport::class)->name('import-data');
    Route::get('/import-data/template', [ImportTemplateController::class, 'emptyTemplate'])->name('import-template');
    Route::get('/import-data/export', [ImportTemplateController::class, 'withRecords'])->name('import-export');
    Route::get('/import-data/history', ImportHistoryList::class)->name('import-history');
    Route::get('/import-data/history/{batchId}', ImportBatchShow::class)->name('import-history.show');

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/sdg-summary/pdf', [ReportController::class, 'sdgSummaryPdf'])->name('sdg-summary.pdf');
        Route::get('/sdg-summary/excel', [ReportController::class, 'sdgSummaryExcel'])->name('sdg-summary.excel');
        Route::get('/indicator/{id}/pdf', [ReportController::class, 'indicatorDetailPdf'])->name('indicator.pdf');
        Route::get('/indicator/{id}/excel', [ReportController::class, 'indicatorDetailExcel'])->name('indicator.excel');
        Route::get('/municipalities/pdf', [ReportController::class, 'municipalityComparisonPdf'])->name('municipalities.pdf');
        Route::get('/municipalities/excel', [ReportController::class, 'municipalityComparisonExcel'])->name('municipalities.excel');
    });
});

// Contributor Routes
Route::middleware(['auth', 'verified', 'role:contributor'])->prefix('contributor')->name('contributor.')->group(function () {
    Route::get('/dashboard', ContributorDashboard::class)->name('dashboard');
    Route::get('/data-entry', DataEntry::class)->name('data-entry');
    Route::get('/submissions', SubmissionStatus::class)->name('submissions');
});

require __DIR__ . '/auth.php';
