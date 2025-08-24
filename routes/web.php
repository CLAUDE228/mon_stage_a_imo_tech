<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

Route::get('/documents/{filename}', function ($filename) {
    $path = storage_path('app/public/documents/' . $filename);

    if (!file_exists($path)) {
        abort(404, "Document introuvable !");
    }

    // Retourne le document directement dans le navigateur
    return Response::file($path);
})->name('show-request.document');

// Routes publiques
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Routes d'authentification
Route::get('/auth', [AuthController::class, 'showLoginForm'])->name('auth');
Route::get('/login', function() {
    return redirect()->route('auth');
})->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// Routes pour les clients
Route::middleware(['auth', 'role:client'])->prefix('client')->group(function () {
    Route::get('/dashboard', [ClientController::class, 'dashboard'])->name('client.dashboard');
    Route::get('/create-loading', [ClientController::class, 'createLoadingForm'])->name('client.create-loading');
    Route::get('/create-unloading', [ClientController::class, 'createUnloadingForm'])->name('client.create-unloading');
    Route::post('/store-request', [ClientController::class, 'storeRequest'])->name('client.store-request');
    Route::get('/request/{id}', [ClientController::class, 'showRequest'])->name('client.show-request');
    Route::post('/payment', [ClientController::class, 'processPayment'])->name('client.process-payment');
    Route::get('/payment-form', [ClientController::class, 'showPaymentForm'])->name('client.payment-form');
    Route::post('/submit-signature/{id}', [ClientController::class, 'submitSignature'])->name('client.submit-signature');
});

// Routes pour les administrateurs
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/pending-requests', [AdminController::class, 'pendingRequests'])->name('admin.pending-requests');
    Route::get('/validated-requests', [AdminController::class, 'validatedRequests'])->name('admin.validated-requests');
    Route::get('/request/{id}', [AdminController::class, 'showRequest'])->name('admin.show-request');
    Route::post('/request/{id}/validate', [AdminController::class, 'validateRequest'])->name('admin.validate-request');
    Route::get('/request/{id}/generate-pdf', [AdminController::class, 'generatePdf'])->name('admin.generate-pdf');
    Route::get('/statistics', [AdminController::class, 'statistics'])->name('admin.statistics');
    Route::post('/request/{id}/send-pdf', [AdminController::class, 'sendPdfByEmail'])->name('admin.send-pdf');
    Route::get('/constituer-bon/{id}', [AdminController::class, 'constituerBon'])->name('admin.constituer-bon');
    Route::post('/generate-bon-final/{id}', [AdminController::class, 'generateBonFinal'])->name('admin.generate-bon-final');
    Route::get('/download-bon-final/{id}', [AdminController::class, 'downloadBonFinal'])->name('admin.download-bon-final');
    Route::get('/download-bon-final-simple/{id}', [AdminController::class, 'downloadBonFinalSimple'])->name('admin.download-bon-final-simple');
    Route::get('/scan-qr', [AdminController::class, 'scanQr'])->name('admin.scan-qr');
    Route::post('/confirm-arrival', [AdminController::class, 'confirmArrival'])->name('admin.confirm-arrival');
    Route::get('/scan-history', [AdminController::class, 'getScanHistory'])->name('admin.scan-history');
    Route::get('/generate-bon-pdf-new/{id}', [AdminController::class, 'generateBonPdfNew'])->name('admin.generate-bon-pdf-new');
    Route::get('/show-bon-html/{id}', [AdminController::class, 'showBonHtml'])->name('admin.show-bon-html');
    Route::post('/send-bon-email/{id}', [AdminController::class, 'sendBonEmail'])->name('admin.send-bon-email');
    Route::get('/parking-stats', [AdminController::class, 'getParkingStatsByMonth'])->name('admin.parking-stats');
    Route::get('/statistics/monthly-data', [AdminController::class, 'getMonthlyData'])->name('admin.statistics.monthly');
    Route::post('/generate-bon-pdf-qr-signature/{id}', [AdminController::class, 'generateBonPdfQrSignature'])->name('admin.generate-bon-pdf-qr-signature');
    Route::post('/send-bon-qr-signature-email/{id}', [AdminController::class, 'sendBonQrSignatureByEmail'])->name('admin.send-bon-qr-signature-email');
    
    // Route manquante ajoutée
    Route::get('/map', [AdminController::class, 'map'])->name('admin.map');
});

// Route pour le test système complet, redirigeant vers la page d'accueil
Route::get('/test-systeme-complet', function () {
    return redirect()->route('welcome'); // Redirige vers la route 'welcome'
})->name('test.system');
