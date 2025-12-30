<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Manager\DashboardController;
use App\Http\Controllers\User\DietLogController;

// --- 管理者後台專區 ---
Route::middleware(['auth', 'verified', 'manager']) // 經過 登入驗證 + Email驗證 + 管理者驗證
    ->prefix('manager')                            // 網址前綴 (localhost/manager/...)
    ->name('manager.')                             // 路由名稱前綴 (manager.dashboard)
    ->group(function () {

        // 後台首頁
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    });

// --- 會員前台專區 ---
Route::middleware(['auth', 'verified'])->group(function () {

    // --- 新增 Onboarding 路由 ---
    Route::get('/onboarding', [OnboardingController::class, 'create'])->name('onboarding');
    Route::post('/onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');

    // 1. 首頁
    Route::get('/dashboard', function () {
        $user = auth()->user();
        // [強制導向邏輯] 如果還沒算過 TDEE，強制踢去 Onboarding 頁面
        if ($user->daily_tdee_target == 0) {
            return redirect()->route('onboarding');
        }

        // 計算今日總熱量
        $todayCalories = auth()->user()->dietLogs()
            ->whereDate('created_at', now()->today())
            ->sum('estimated_calories');

        return Inertia::render('Dashboard', [
            'todayCalories' => $todayCalories,
            'remainingCalories' => 1800 - $todayCalories, // 假設目標是 1800
        ]);
    })->name('dashboard');

    // --- 修改這裡 ---
    // 顯示上傳頁
    Route::get('/upload', [DietLogController::class, 'create'])->name('upload');
    // 處理上傳動作
    Route::post('/upload', [DietLogController::class, 'store'])->name('upload.store');

    // 3. 歷史紀錄 (先給一個空殼)
    Route::get('/history', [DietLogController::class, 'index'])->name('history');
});


Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
