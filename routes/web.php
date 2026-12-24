<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/search', [SearchController::class, 'index']);
Route::get('/company/{company}', [CompanyController::class, 'show']);

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/profile', [\App\Http\Controllers\CabinetController::class, 'dashboard'])->name('profile');
    Route::post('/profile', [\App\Http\Controllers\CabinetController::class, 'update'])->name('profile.update');

    Route::post('/company/{company}/documents', [DocumentController::class, 'store']);
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy']);
});

Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->middleware(\App\Http\Middleware\LogDownload::class);
Route::get('/privacy-policy', function () {
    return view('privacy');
})->name('privacy');

use App\Http\Controllers\Auth\PasswordResetController;

Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

// Импорт компании и документов из ответа GigaChat (только для авторизованных)
Route::middleware('auth')->group(function () {
    Route::post('/search/import', [SearchController::class, 'import'])->name('search.import');
});

// Чат-бот поиска, каталоги компаний и документов, свежие файлы на главной
Route::post('/search/chat', \App\Http\Controllers\ChatController::class)
    ->name('search.chat')->middleware('throttle:30,1');
Route::get('/companies', [\App\Http\Controllers\CatalogController::class, 'companies'])->name('companies.index');
Route::get('/documents', [\App\Http\Controllers\CatalogController::class, 'documents'])->name('documents.index');
\Illuminate\Support\Facades\View::composer('home', function ($view) {
    $view->with('recentDocuments', \App\Models\Document::with('company')->latest()->limit(6)->get());
});
// Личный кабинет
Route::middleware('auth')->group(function () {
    Route::get('/profile/files', [\App\Http\Controllers\CabinetController::class, 'files'])->name('profile.files');
    Route::get('/profile/favorites', [\App\Http\Controllers\CabinetController::class, 'favorites'])->name('profile.favorites');
    Route::get('/profile/settings', [\App\Http\Controllers\CabinetController::class, 'settings'])->name('profile.settings');
    Route::post('/profile/password', [\App\Http\Controllers\CabinetController::class, 'password'])->name('profile.password');
    Route::post('/profile/documents', [\App\Http\Controllers\CabinetController::class, 'storeDocument'])->name('profile.documents.store');
    Route::put('/profile/documents/{document}', [\App\Http\Controllers\CabinetController::class, 'updateDocument'])->name('profile.documents.update');
    Route::delete('/profile/documents/{document}', [\App\Http\Controllers\CabinetController::class, 'destroyDocument'])->name('profile.documents.destroy');
    Route::post('/companies/{company}/favorite', [\App\Http\Controllers\CabinetController::class, 'toggleFavorite'])->name('companies.favorite');
});
// Просмотр документа в браузере
Route::get('/documents/{document}/preview', [\App\Http\Controllers\DocumentPreviewController::class, 'show'])->name('documents.preview');

// Админ-панель
Route::prefix('admin')->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    Route::get('/', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/users', [\App\Http\Controllers\AdminController::class, 'users'])->name('admin.users');
    Route::put('/users/{user}', [\App\Http\Controllers\AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::post('/users/{user}/reset-password', [\App\Http\Controllers\AdminController::class, 'resetPassword'])->name('admin.users.reset');
    Route::delete('/users/{user}', [\App\Http\Controllers\AdminController::class, 'deleteUser'])->name('admin.users.delete');

    Route::get('/companies', [\App\Http\Controllers\AdminController::class, 'companies'])->name('admin.companies');
    Route::delete('/companies/{company}', [\App\Http\Controllers\AdminController::class, 'deleteCompany'])->name('admin.companies.delete');

    Route::get('/documents', [\App\Http\Controllers\AdminController::class, 'documents'])->name('admin.documents');
    Route::delete('/documents/{document}', [\App\Http\Controllers\AdminController::class, 'deleteDocument'])->name('admin.documents.delete');

    Route::get('/downloads', [\App\Http\Controllers\AdminController::class, 'downloads'])->name('admin.downloads');
    Route::get('/logs', [\App\Http\Controllers\AdminController::class, 'logs'])->name('admin.logs');
});

// Стрим файла для встроенного просмотра (PDF в iframe)
Route::get('/documents/{document}/file', [\App\Http\Controllers\DocumentPreviewController::class, 'file'])->name('documents.file');

// Отчёт по компаниям
Route::get('/report/companies', [\App\Http\Controllers\CompanyReportController::class, 'index'])->name('report.companies');
Route::get('/report/companies/download', [\App\Http\Controllers\CompanyReportController::class, 'download'])->name('report.companies.download');

// Отчёт по документам
Route::get('/report/documents', [\App\Http\Controllers\DocumentReportController::class, 'index'])->name('report.documents');
Route::get('/report/documents/download', [\App\Http\Controllers\DocumentReportController::class, 'download'])->name('report.documents.download');

// Отчёты
Route::get('/report', [\App\Http\Controllers\ReportController::class, 'index'])->name('report.index');
Route::get('/report/download', [\App\Http\Controllers\ReportController::class, 'download'])->name('report.download');
Route::get('/report/companies', [\App\Http\Controllers\CompanyReportController::class, 'index'])->name('report.companies');
Route::get('/report/companies/download', [\App\Http\Controllers\CompanyReportController::class, 'download'])->name('report.companies.download');
Route::get('/report/documents', [\App\Http\Controllers\DocumentReportController::class, 'index'])->name('report.documents');
Route::get('/report/documents/download', [\App\Http\Controllers\DocumentReportController::class, 'download'])->name('report.documents.download');

// Полная таблица сравнения всех компаний
Route::get('/report/companies/all', [\App\Http\Controllers\CompanyComparisonController::class, 'index'])->name('report.comparison.all');

// Интерактивное сравнение компаний

// Интерактивное сравнение компаний
Route::get('/compare', [\App\Http\Controllers\CompareController::class, 'index'])->name('compare.index');
Route::get('/compare/search', [\App\Http\Controllers\CompareController::class, 'search'])->name('compare.search');
