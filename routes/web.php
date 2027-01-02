<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\CarController;
use App\Http\Controllers\Front\ArticleController;
use App\Http\Controllers\Front\PageController;
use App\Http\Controllers\Front\ContactController;
use App\Http\Controllers\ExpertSystemController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CarController as AdminCarController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\Es\DashboardController as AdminEsDashboardController;
use App\Http\Controllers\Admin\Es\CarTypeController as AdminEsCarTypeController;
use App\Http\Controllers\Admin\Es\FactController as AdminEsFactController;
use App\Http\Controllers\Admin\Es\RuleController as AdminEsRuleController;
use App\Http\Controllers\Admin\Es\ConsultationController as AdminEsConsultationController;
use App\Http\Controllers\Dss\DashboardController as DssDashboardController;
use App\Http\Controllers\Dss\PeriodController as DssPeriodController;
use App\Http\Controllers\Dss\MasterInsuranceController as DssMasterInsuranceController;
use App\Http\Controllers\Dss\CriterionController as DssCriterionController;
use App\Http\Controllers\Dss\AlternativeController as DssAlternativeController;
use App\Http\Controllers\Dss\ReportController as DssReportController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// => PUBLIC - Halaman yang tidak perlu autentikasi/login
Route::get('/', [HomeController::class, 'index'])->name('home');

// Katalog & Detail Mobil
Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/{car:slug}', [CarController::class, 'show'])->name('cars.show');

// Sistem Pakar Pemilihan Mobil
Route::prefix('sistem-pakar')->name('es.')->group(function () {
    Route::get('/', [ExpertSystemController::class, 'landing'])->name('landing');
    Route::get('/konsultasi/mulai-ulang', [ExpertSystemController::class, 'reset'])->name('reset');
    Route::post('/konsultasi/submit-all', [ExpertSystemController::class, 'submitAll'])->name('submit-all');

    Route::get('/konsultasi/step-1', [ExpertSystemController::class, 'step1'])->name('step1');
    Route::post('/konsultasi/step-1', [ExpertSystemController::class, 'storeStep1'])->name('step1.store');

    Route::get('/konsultasi/step-2', [ExpertSystemController::class, 'step2'])->name('step2');
    Route::post('/konsultasi/step-2', [ExpertSystemController::class, 'storeStep2'])->name('step2.store');

    Route::get('/konsultasi/step-3', [ExpertSystemController::class, 'step3'])->name('step3');
    Route::post('/konsultasi/step-3', [ExpertSystemController::class, 'storeStep3'])->name('step3.store');

    Route::get('/konsultasi/step-4', [ExpertSystemController::class, 'step4'])->name('step4');
    Route::post('/konsultasi/step-4', [ExpertSystemController::class, 'storeStep4'])->name('step4.store');

    Route::get('/konsultasi/review', [ExpertSystemController::class, 'review'])->name('review');
    Route::post('/konsultasi/review', [ExpertSystemController::class, 'storeReview'])->name('review.store');

    Route::get('/konsultasi/proses', [ExpertSystemController::class, 'loading'])->name('loading');
    Route::post('/konsultasi/execute', [ExpertSystemController::class, 'execute'])->name('execute');

    Route::get('/hasil/{sessionCode}', [ExpertSystemController::class, 'result'])->name('result');

    Route::get('/riwayat', [ExpertSystemController::class, 'history'])->name('history');
    Route::delete('/riwayat/{sessionCode}', [ExpertSystemController::class, 'destroyHistory'])
        ->middleware(['auth', 'admin'])
        ->name('history.destroy');
});

// Artikel
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');

// Halaman Statis (About, Services, dll)
Route::get('/pages/{page:slug}', [PageController::class, 'show'])->name('pages.show');

// Kontak
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// => AUTENTIKASI - Bawaan Laravel Breeze
Route::get('/dashboard', function () {
    if (auth()->user()->is_admin) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

// => ADMIN - Halaman yang memerlukan autentikasi + role admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // 1. Dashboard
    Route::get('/', function () {
        $carStats = \App\Models\Car::query()
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) as available_count, SUM(CASE WHEN status = 'sold' THEN 1 ELSE 0 END) as sold_count")
            ->first();
        $totalCars = (int) ($carStats->total ?? 0);
        $availableCars = (int) ($carStats->available_count ?? 0);
        $soldCars = (int) ($carStats->sold_count ?? 0);
        $unreadMessages = \Illuminate\Support\Facades\Cache::remember(
            'admin_unread_messages_count',
            300,
            fn () => \App\Models\Message::where('is_read', false)->count()
        );
        $recentCars = \App\Models\Car::with(['brand', 'primaryImage'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalCars',
            'availableCars',
            'soldCars',
            'unreadMessages',
            'recentCars'
        ));
    })->name('dashboard');

    // 2. Katalog - Brand (tanpa show)
    Route::resource('brands', BrandController::class)->except(['show']);

    // Katalog - Car (tanpa show)
    Route::resource('cars', AdminCarController::class)->except(['show']);

    // 3. Konten - Category (tanpa show)
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Konten - Article (tanpa show)
    Route::resource('articles', AdminArticleController::class)->except(['show']);

    // Konten - Page (tanpa show)
    Route::resource('pages', AdminPageController::class)->except(['show']);

    // 4. CRM - Messages (hanya index, show, destroy)
    Route::resource('messages', MessageController::class)->only(['index', 'show', 'destroy']);

    // Tandai pesan sudah dibaca
    Route::patch('messages/{message}/read', [MessageController::class, 'markRead'])->name('messages.markRead');

    // Set foto utama
    Route::patch('car-images/{image}/set-primary', [AdminCarController::class, 'setPrimary'])->name('car-images.setPrimary');

    // Hapus satu foto galeri
    Route::delete('car-images/{image}', [AdminCarController::class, 'deleteImage'])->name('car-images.delete');
});

// => ADMIN ES - Sistem Pakar Pemilihan Mobil (Metode Certainty Factor)
Route::middleware(['auth', 'admin'])->prefix('admin/es')->name('admin.es.')->group(function () {
    Route::get('/', [AdminEsDashboardController::class, 'index'])->name('dashboard');
    Route::post('/reset-baseline', [AdminEsDashboardController::class, 'resetBaseline'])->name('reset-baseline');

    // Kelola Segmen / Tipe Mobil (Hipotesis)
    Route::resource('car-types', AdminEsCarTypeController::class)->except(['show']);

    // Kelola Fakta & Pertanyaan Wizard
    Route::resource('facts', AdminEsFactController::class)->except(['show']);

    // Kelola Aturan & Bobot CF Pakar
    Route::resource('rules', AdminEsRuleController::class)->except(['show']);
    Route::patch('rules/{rule}/toggle-active', [AdminEsRuleController::class, 'toggleActive'])->name('rules.toggle-active');

    // Riwayat & Audit Konsultasi Pelanggan
    Route::get('consultations', [AdminEsConsultationController::class, 'index'])->name('consultations.index');
    Route::get('consultations/{consultation}', [AdminEsConsultationController::class, 'show'])->name('consultations.show');
    Route::delete('consultations/{consultation}', [AdminEsConsultationController::class, 'destroy'])->name('consultations.destroy');
});

// => ADMIN DSS - Sistem Pendukung Keputusan Mitra Asuransi (Metode TOPSIS)
Route::middleware(['auth', 'admin'])->prefix('admin/dss')->name('dss.')->group(function () {
    Route::get('/', [DssDashboardController::class, 'index'])->name('dashboard');
    Route::get('/custom', [DssDashboardController::class, 'custom'])->name('custom');
    Route::get('/topsis', [DssDashboardController::class, 'topsis'])->name('topsis');
    Route::get('/simulation', [DssDashboardController::class, 'simulation'])->name('simulation');

    // Kelola Periode Keputusan SPK
    Route::prefix('periods')->name('periods.')->group(function () {
        Route::post('/', [DssPeriodController::class, 'store'])->name('store');
        Route::put('/{period}', [DssPeriodController::class, 'update'])->name('update');
        Route::patch('/{period}/toggle-status', [DssPeriodController::class, 'toggleStatus'])->name('toggle-status');
        Route::post('/{period}/clone', [DssPeriodController::class, 'clone'])->name('clone');
        Route::delete('/{period}', [DssPeriodController::class, 'destroy'])->name('destroy');
    });

    // Master Asuransi (Bank Data Perusahaan, Import Resmi OJK Excel/CSV & Pilih Cepat ke Periode SPK)
    Route::prefix('master-asuransi')->name('master.')->group(function () {
        Route::get('/', [DssMasterInsuranceController::class, 'index'])->name('index');
        Route::post('/', [DssMasterInsuranceController::class, 'store'])->name('store');
        Route::get('/template-xlsx', [DssMasterInsuranceController::class, 'downloadTemplateXlsx'])->name('template-xlsx');
        Route::get('/template-csv', [DssMasterInsuranceController::class, 'downloadTemplateCsv'])->name('template-csv');
        Route::post('/import-preview', [DssMasterInsuranceController::class, 'previewImport'])->name('import-preview');
        Route::post('/import-confirm', [DssMasterInsuranceController::class, 'confirmImport'])->name('import-confirm');
        Route::post('/import-cancel', [DssMasterInsuranceController::class, 'cancelImportPreview'])->name('import-cancel');
        Route::post('/bulk-attach', [DssMasterInsuranceController::class, 'attachBulk'])->name('bulk-attach');
        Route::post('/{masterInsurance}/attach', [DssMasterInsuranceController::class, 'attachSingle'])->name('attach');
        Route::delete('/{masterInsurance}/detach', [DssMasterInsuranceController::class, 'detachFromPeriod'])->name('detach');
        Route::put('/{masterInsurance}', [DssMasterInsuranceController::class, 'update'])->name('update');
        Route::delete('/{masterInsurance}', [DssMasterInsuranceController::class, 'destroy'])->name('destroy');
    });

    // Kelola Kriteria & Bobot (terhubung ke Kustom SPK per periode)
    Route::prefix('criteria')->name('criteria.')->group(function () {
        Route::get('/', [DssCriterionController::class, 'index'])->name('index');
        Route::post('/', [DssCriterionController::class, 'store'])->name('store');
        Route::put('/weights', [DssCriterionController::class, 'updateWeights'])->name('weights.update');
        Route::post('/reset', [DssCriterionController::class, 'resetWeights'])->name('reset');
        Route::put('/{criterion}', [DssCriterionController::class, 'update'])->name('update');
        Route::delete('/{criterion}', [DssCriterionController::class, 'destroy'])->name('destroy');
    });

    // Kelola Penilaian & Alternatif Asuransi (terhubung ke Kustom SPK per periode)
    Route::prefix('alternatives')->name('alternatives.')->group(function () {
        Route::get('/', [DssAlternativeController::class, 'index'])->name('index');
        Route::get('/create', [DssAlternativeController::class, 'create'])->name('create');
        Route::post('/', [DssAlternativeController::class, 'store'])->name('store');
        Route::put('/bulk-scores', [DssAlternativeController::class, 'bulkUpdateScores'])->name('bulk-scores');
        Route::get('/template-csv', [DssAlternativeController::class, 'downloadCsvTemplate'])->name('template-csv');
        Route::post('/import-csv', [DssAlternativeController::class, 'importCsv'])->name('import-csv');
        Route::post('/reset-baseline', [DssAlternativeController::class, 'resetBaseline'])->name('reset-baseline');
        Route::get('/{alternative}/edit', [DssAlternativeController::class, 'edit'])->name('edit');
        Route::put('/{alternative}', [DssAlternativeController::class, 'update'])->name('update');
        Route::patch('/{alternative}/toggle-active', [DssAlternativeController::class, 'toggleActive'])->name('toggle-active');
        Route::patch('/{alternative}/toggle-partner', [DssAlternativeController::class, 'toggleOfficialPartner'])->name('toggle-partner');
        Route::delete('/{alternative}', [DssAlternativeController::class, 'destroy'])->name('destroy');
    });

    // Laporan & Snapshot Keputusan
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [DssReportController::class, 'index'])->name('index');
        Route::post('/snapshot', [DssReportController::class, 'storeSnapshot'])->name('snapshot.store');
        Route::get('/snapshot/{decisionLog}', [DssReportController::class, 'showSnapshot'])->name('snapshot.show');
        Route::delete('/snapshot/{decisionLog}', [DssReportController::class, 'destroySnapshot'])->name('snapshot.destroy');
        Route::get('/print', [DssReportController::class, 'printReport'])->name('print');
        Route::get('/export-csv', [DssReportController::class, 'exportCsv'])->name('export-csv');
    });
});
