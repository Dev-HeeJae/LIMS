<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\EthicsController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\SitemapController;

// 사이트맵 라우트
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// 인증 라우트
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 보호된 라우트 (인증 필요)
Route::middleware(['custom.auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/user-management', [DashboardController::class, 'userManagement'])->name('user-management');
    Route::get('/building-management', [DashboardController::class, 'buildingManagement'])->name('building-management');
    Route::get('/room-management', [DashboardController::class, 'roomManagement'])->name('room-management');
    Route::get('/team-management', [DashboardController::class, 'teamManagement'])->name('team-management');
    Route::get('/cage-distribution-dashboard', [DashboardController::class, 'cageDistributionDashboard'])->name('cage-distribution-dashboard');
    Route::get('/rack-management', [DashboardController::class, 'rackManagement'])->name('rack-management');
    Route::get('/iacuc-management', [DashboardController::class, 'iacucManagement'])->name('iacuc-management');
    Route::get('/cage-allocation', [DashboardController::class, 'cageAllocation'])->name('cage-allocation');
    Route::get('/general-user-dashboard', [DashboardController::class, 'generalUserDashboard'])->name('general-user-dashboard');
    Route::get('/animal-introduction-wizard', [DashboardController::class, 'animalIntroductionWizard'])->name('animal-introduction-wizard');
    Route::get('/animal-intake', [DashboardController::class, 'animalIntake'])->name('animal-intake');
    Route::post('/animal-intake', [DashboardController::class, 'storeAnimalIntake'])->name('animal-intake.store');
    Route::get('/statistics-reports', [DashboardController::class, 'statisticsReports'])->name('statistics-reports');
    Route::post('/profile/update', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/ethics-manager-dashboard', [DashboardController::class, 'ethicsManagerDashboard'])->name('ethics-manager-dashboard');
    Route::get('/approval-number-management', [DashboardController::class, 'approvalNumberManagement'])->name('approval-number-management');
        Route::get('/cage-distribution', [DashboardController::class, 'cageDistribution'])->name('cage-distribution');
    Route::get('/user-cage-management', [DashboardController::class, 'userCageManagement'])->name('user-cage-management');
    
    // 테스트 라우트
    Route::get('/test-exception', [TestController::class, 'test'])->name('test-exception');
    
    // 메시지 관련 라우트
    Route::resource('messages', MessageController::class);
    Route::post('/messages/{message}/reply', [MessageController::class, 'reply'])->name('messages.reply');
    Route::get('/messages/{message}/files/{file}/download', [MessageController::class, 'downloadFile'])->name('messages.files.download');
    
    // 장바구니 관련 라우트
    Route::post('/messages/add-to-cart', [MessageController::class, 'addToCart'])->name('messages.add-to-cart');
    Route::get('/messages/cart', [MessageController::class, 'cart'])->name('messages.cart');
    Route::delete('/messages/cart/{cartItem}', [MessageController::class, 'removeFromCart'])->name('messages.cart.remove');
    Route::post('/messages/cart/send', [MessageController::class, 'sendFromCart'])->name('messages.cart.send');
    Route::get('/messages/cart/{cartItem}/files/{fileIndex}/download', [MessageController::class, 'downloadCartFile'])->name('messages.cart.files.download');
    
    // 윤리관리자 라우트 (감사 전용)
    Route::prefix('ethics')->name('ethics.')->middleware(['custom.auth'])->group(function () {
        Route::get('/', [EthicsController::class, 'index'])->name('dashboard');
        
        // 로그 감사 라우트
        Route::get('/audit/system-logs', [EthicsController::class, 'auditSystemLogs'])->name('audit.system-logs');
        Route::get('/audit/message-logs', [EthicsController::class, 'auditMessageLogs'])->name('audit.message-logs');
        Route::get('/audit/user-activity', [EthicsController::class, 'auditUserActivity'])->name('audit.user-activity');
        
        // 기존 감사 라우트 (읽기 전용)
        Route::get('/audit/users', [EthicsController::class, 'auditUsers'])->name('audit.users');
        Route::get('/audit/buildings', [EthicsController::class, 'auditBuildings'])->name('audit.buildings');
        Route::get('/audit/rooms', [EthicsController::class, 'auditRooms'])->name('audit.rooms');
        Route::get('/audit/racks', [EthicsController::class, 'auditRacks'])->name('audit.racks');
        Route::get('/audit/cages', [EthicsController::class, 'auditCages'])->name('audit.cages');
        Route::get('/audit/animals', [EthicsController::class, 'auditAnimals'])->name('audit.animals');
        Route::get('/audit/iacuc', [EthicsController::class, 'auditIacuc'])->name('audit.iacuc');
        Route::get('/audit/messages', [EthicsController::class, 'auditMessages'])->name('audit.messages');
        Route::get('/audit/work-logs', [EthicsController::class, 'auditWorkLogs'])->name('audit.work-logs');
    });
});
