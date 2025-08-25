<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    VoucherController,
    OrderController,
    TopUpController,
    RedeemController,
    PdfController,
    MerchantController,
    AuthController,
    MerchantReportController,
    MerchantReceiptController,
    MerchantScanController
};
use App\Http\Controllers\Admin\{
    AdminDashboardController,
    MerchantAdminController,
    ReportAdminController,
    SettlementAdminController,
    SettlementExportController,
    SettlementStateController,
    VoucherAdminController
};
use App\Http\Controllers\Customer\HomeController as CustomerHome;

// NEU: Outlet-Controller (Login & Dashboard)
use App\Http\Controllers\Outlet\{
    OutletAuthController,
    OutletDashboardController
};

// NEU: Minimaler Passwort-Reset-Flow (ohne Pakete)
use App\Http\Controllers\Auth\PasswordResetController;

// Direktzugriff auf /admin -> Dashboard
Route::redirect('/admin', '/admin/dashboard');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 🔐 Passwort-Reset (minimaler Flow)
// - /password/reset           (Form: E-Mail eingeben)
// - /password/email           (POST: Link versenden)
// - /password/reset/{token}   (Form: neues Passwort)
// - /password/reset           (POST: Passwort speichern)
Route::get('/password/reset', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [PasswordResetController::class, 'reset'])->name('password.update');

// Öffentlich
Route::get('/voucher/{code}', [VoucherController::class, 'showPublic'])->name('voucher.public');
Route::get('/voucher/pdf/{publicCode}', [PdfController::class, 'voucherPdf'])->name('voucher.pdf');

// Kunde – öffentliche Aktionen
Route::post('/buy',   [OrderController::class, 'buy'])->name('buy');
Route::post('/topup', [TopUpController::class, 'topup'])->name('topup');

// Customer-Bereich (geschützt)
Route::middleware(['role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/', CustomerHome::class)->name('home');
});

// Händler (geschützt)
Route::middleware(['role:merchant'])->group(function () {
    Route::get('/merchant', [MerchantController::class, 'dashboard'])->name('merchant.dashboard');

    // QR-Scan-Seite
    Route::get('/merchant/scan', [MerchantScanController::class, 'scan'])->name('merchant.scan');

    // Reports (Händler)
    Route::get('/merchant/reports', [MerchantReportController::class, 'index'])->name('merchant.reports.index');
    Route::get('/merchant/reports/csv', [MerchantReportController::class, 'csv'])->name('merchant.reports.csv');

    // Einlösen (mit Throttle)
    Route::post('/redeem', [RedeemController::class, 'redeem'])
        ->middleware('throttle:10,1')
        ->name('redeem');

    // Quittung
    Route::get('/merchant/receipt/{transaction}', [MerchantReceiptController::class, 'show'])->name('merchant.redeem.receipt');
});

// Admin (geschützt)
Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Händlerverwaltung
    Route::get('/merchants',                        [MerchantAdminController::class, 'index'])->name('merchants.index');
    Route::get('/merchants/create',                 [MerchantAdminController::class, 'create'])->name('merchants.create');
    Route::post('/merchants',                       [MerchantAdminController::class, 'store'])->name('merchants.store');
    Route::post('/merchants/{merchant}/attach-user',[MerchantAdminController::class, 'attachUser'])->name('merchants.attachUser');
    Route::get('/merchants/{merchant}/edit',        [MerchantAdminController::class, 'edit'])->name('merchants.edit');
    Route::put('/merchants/{merchant}',             [MerchantAdminController::class, 'update'])->name('merchants.update');

    // Admin-Report (alle Händler)
    Route::get('/reports',     [ReportAdminController::class, 'index'])->name('reports.index');
    Route::get('/reports/csv', [ReportAdminController::class, 'csv'])->name('reports.csv');

    // Settlements (Monatsabschlüsse) + SEPA + Statuswechsel + Detail + CSV
    Route::get('/settlements',                  [SettlementAdminController::class, 'index'])->name('settlements.index');
    Route::post('/settlements/generate',        [SettlementAdminController::class, 'generate'])->name('settlements.generate');
    Route::get('/settlements/{settlement}',     [SettlementAdminController::class, 'show'])->name('settlements.show');
    Route::get('/settlements/{settlement}/csv', [SettlementAdminController::class, 'csv'])->name('settlements.csv');
    Route::get('/settlements/{settlement}/sepa',[SettlementExportController::class, 'sepa'])->name('settlements.sepa');
    Route::post('/settlements/{settlement}/paid',[SettlementStateController::class, 'markPaid'])->name('settlements.paid');

    // Gutscheine (ISSUE + Admin-Aktionen)
    Route::get('/vouchers',                    [VoucherAdminController::class, 'index'])->name('vouchers.index');
    Route::get('/vouchers/create',             [VoucherAdminController::class, 'create'])->name('vouchers.create');
    Route::post('/vouchers',                   [VoucherAdminController::class, 'store'])->name('vouchers.store');
    Route::post('/vouchers/{voucher}/block',   [VoucherAdminController::class, 'block'])->name('vouchers.block');
    Route::post('/vouchers/{voucher}/unblock', [VoucherAdminController::class, 'unblock'])->name('vouchers.unblock');
    Route::post('/vouchers/{voucher}/topup',   [VoucherAdminController::class, 'topup'])->name('vouchers.topup');

    // Ausgabestellen (CRUD)
    Route::resource('outlets', \App\Http\Controllers\Admin\OutletController::class)->except(['show']);

    // Ausgabestelle wechseln (Dropdown)
    Route::post('/outlet/switch', [\App\Http\Controllers\Admin\OutletSwitchController::class, 'switch'])
        ->name('outlet.switch');

    // Kasse & Abrechnung je Ausgabestelle
    Route::get('/outlets/accounting',     [\App\Http\Controllers\Admin\OutletAccountingController::class,'index'])->name('outlet.accounting');
    Route::post('/outlets/closure',       [\App\Http\Controllers\Admin\OutletAccountingController::class,'closeDay'])->name('outlet.closure');
    Route::get('/outlets/accounting/csv', [\App\Http\Controllers\Admin\OutletAccountingController::class,'csv'])->name('outlet.accounting.csv');

    // Schnell-Passwort setzen (Admin)
    Route::post('/merchants/{merchant}/set-password',                [\App\Http\Controllers\Admin\MerchantPasswordController::class, 'set'])->name('merchants.setPassword');
    Route::post('/merchants/{merchant}/users/{user}/set-password',   [\App\Http\Controllers\Admin\MerchantPasswordController::class, 'set'])->name('merchants.users.setPassword');
    Route::post('/users/{user}/set-password',                        [\App\Http\Controllers\Admin\UserPasswordController::class, 'setById'])->name('users.setPassword');
    Route::post('/users/set-password-by-email',                      [\App\Http\Controllers\Admin\UserPasswordController::class, 'setByEmail'])->name('users.setPasswordByEmail');
});

// NEU: Outlet-Login (öffentlich)
Route::prefix('outlet')->name('outlet.')->group(function () {
    Route::get('/login',  [OutletAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [OutletAuthController::class, 'login']);
    Route::post('/logout',[OutletAuthController::class, 'logout'])->name('logout');
});

// NEU: Outlet-Bereich (geschützt über Guard: outlet)
Route::middleware('auth:outlet')->prefix('outlet')->name('outlet.')->group(function () {
    Route::get('/', [OutletDashboardController::class, 'index'])->name('dashboard');
});

// Passwort-Änderung für eingeloggte Nutzer
Route::middleware('auth')->group(function () {
    Route::get('/password/change',  [\App\Http\Controllers\PasswordChangeController::class, 'show'])->name('password.change.form');
    Route::post('/password/change', [\App\Http\Controllers\PasswordChangeController::class, 'update'])->name('password.change.update');
});

/**
 * Root: Gäste -> /login
 * Eingeloggte -> je nach Rolle zum Dashboard
 */
Route::get('/', function () {
    if (auth()->check()) {
        $role = auth()->user()->role ?? null;
        return match ($role) {
            'admin'    => redirect()->route('admin.dashboard'),
            'merchant' => redirect()->route('merchant.dashboard'),
            'customer' => redirect()->route('customer.home'),
            default    => redirect()->route('login'),
        };
    }
    return redirect()->route('login');
})->name('root');

// Optional: Landing weiterhin erreichbar
Route::view('/landing', 'landing')->name('landing');
