<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KurirController;
use App\Http\Controllers\LembarController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

// Public Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth: Login, Register, Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Questions
Route::post('question/store', [QuestionController::class, 'store'])->name('question.store');
Route::get('question/respon', [QuestionController::class, 'respon'])->name('question.respon');

// Protected Routes (Wajib Login)
Route::middleware(['checkislogin'])->group(function () {
    // Main Dashboard (dispatch by role)
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Khusus Role Admin
    Route::middleware(['checkrole:admin'])->group(function () {
        Route::get('/dashboard/export', [DashboardController::class, 'exportLaporan'])->name('dashboard.export');
        // CRUD Pelanggan (Data Pembeli)
        Route::resource('pelanggan', PelangganController::class);

        // CRUD User & Quick Role Switcher
        Route::patch('user/{id}/role', [UserController::class, 'updateRole'])->name('user.update-role');
        Route::resource('user', UserController::class);

        // CRUD Mitra
        Route::resource('mitra', MitraController::class);

        // CRUD Kurir
        Route::resource('kurir', KurirController::class);

        // Verifikasi Akun (Mitra, Kurir, Admin)
        Route::prefix('admin/verification')->name('admin.verification.')->group(function () {
            Route::get('/', [VerificationController::class, 'index'])->name('index');
            Route::patch('/{id}/approve', [VerificationController::class, 'approve'])->name('approve');
            Route::patch('/{id}/reject', [VerificationController::class, 'reject'])->name('reject');
        });
    });
});

/*
|--------------------------------------------------------------------------
| Lembar (Sistem Printing Mahasiswa) Routes
|--------------------------------------------------------------------------
| Terintegrasi dengan Tabler Core + Desain Khas Lembar
*/
Route::prefix('lembar')->name('lembar.')->group(function () {
    // Pesan & Komplain (Semua role yang sudah login)
    Route::middleware(['checkislogin'])->group(function () {
        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{id}', [MessageController::class, 'show'])->name('messages.show');
        Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
        Route::get('/complaints', [MessageController::class, 'complaints'])->name('complaints.index');
    });
    // Role: Pembeli (Buyer)
    Route::middleware(['checkislogin', 'checkrole:pelanggan'])->prefix('buyer')->name('buyer.')->group(function () {
        Route::get('/home', [LembarController::class, 'buyerHome'])->name('home');
        Route::get('/marketplace', [LembarController::class, 'buyerMarketplace'])->name('marketplace');
        Route::get('/orders', [LembarController::class, 'buyerOrders'])->name('orders');
        Route::post('/orders', [LembarController::class, 'storeOrder'])->name('orders.store');
        Route::post('/orders/{id}/payment', [LembarController::class, 'uploadPayment'])->name('orders.payment');
        Route::patch('/orders/{id}/confirm', [LembarController::class, 'confirmBuyerOrder'])->name('orders.confirm');
        Route::get('/addresses', [LembarController::class, 'buyerAddresses'])->name('addresses');
        Route::post('/addresses', [LembarController::class, 'storeAddress'])->name('addresses.store');
        Route::patch('/addresses/{id}/primary', [LembarController::class, 'setPrimaryAddress'])->name('addresses.primary');
        Route::delete('/addresses/{id}', [LembarController::class, 'deleteAddress'])->name('addresses.destroy');
        Route::get('/profile', [LembarController::class, 'buyerProfile'])->name('profile');
        Route::patch('/profile', [LembarController::class, 'updateBuyerProfile'])->name('profile.update');
    });

    // Role: Mitra Printing (Partner)
    Route::middleware(['checkislogin', 'checkrole:mitra'])->prefix('partner')->name('partner.')->group(function () {
        Route::get('/dashboard', [LembarController::class, 'partnerDashboard'])->name('dashboard');
        Route::get('/incoming', [LembarController::class, 'partnerIncoming'])->name('incoming');
        Route::patch('/incoming/{id}/accept', [LembarController::class, 'acceptPartnerOrder'])->name('incoming.accept');
        Route::patch('/incoming/{id}/reject', [LembarController::class, 'rejectPartnerOrder'])->name('incoming.reject');
        Route::get('/queue', [LembarController::class, 'partnerQueue'])->name('queue');
        Route::patch('/queue/{id}/ready', [LembarController::class, 'markPartnerOrderReady'])->name('queue.ready');
        Route::get('/services', [LembarController::class, 'partnerServices'])->name('services');
        Route::patch('/services', [LembarController::class, 'updatePartnerServices'])->name('services.update');
        Route::get('/schedule', [LembarController::class, 'partnerSchedule'])->name('schedule');
        Route::patch('/schedule', [LembarController::class, 'updatePartnerSchedule'])->name('schedule.update');
        Route::get('/revenue', [LembarController::class, 'partnerRevenue'])->name('revenue');
    });

    // Role: Kurir (Courier)
    Route::middleware(['checkislogin', 'checkrole:kurir'])->prefix('courier')->name('courier.')->group(function () {
        Route::get('/dashboard', [LembarController::class, 'courierDashboard'])->name('dashboard');
        Route::post('/tasks/{id}/claim', [LembarController::class, 'claimCourierTask'])->name('tasks.claim');
        Route::get('/tasks', [LembarController::class, 'courierTasks'])->name('tasks');
        Route::patch('/tasks/{id}/complete', [LembarController::class, 'completeCourierTask'])->name('tasks.complete');
        Route::get('/history', [LembarController::class, 'courierHistory'])->name('history');
    });

    // Role: Administrator (Admin)
    Route::middleware(['checkislogin', 'checkrole:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [LembarController::class, 'adminDashboard'])->name('dashboard');
        Route::get('/partners', [LembarController::class, 'adminPartners'])->name('partners');
        Route::get('/orders', [LembarController::class, 'adminOrders'])->name('orders');
        Route::get('/orders/{id}', [LembarController::class, 'adminOrderDetail'])->name('orders.show');
        Route::get('/payments', [LembarController::class, 'adminPayments'])->name('payments');
        Route::patch('/payments/{id}/verify', [LembarController::class, 'verifyPayment'])->name('payments.verify');
        Route::patch('/payments/{id}/reject', [LembarController::class, 'rejectPayment'])->name('payments.reject');
        Route::get('/complaints', [LembarController::class, 'adminComplaints'])->name('complaints');
        Route::get('/complaints', [LembarController::class, 'adminComplaints'])->name('complaints');
        Route::patch('/complaints/{id}/reprint', [LembarController::class, 'reprintComplaint'])->name('complaints.reprint');
        Route::patch('/complaints/{id}/resolve', [LembarController::class, 'resolveComplaint'])->name('complaints.resolve');
    });
});
