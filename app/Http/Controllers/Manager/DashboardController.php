<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DietLog;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        // 傳遞一些基本統計數據給後台首頁
        return Inertia::render('Manager/Dashboard', [
            'stats' => [
                'total_users' => User::where('role', 'user')->count(),
                'total_logs'  => DietLog::count(),
            ]
        ]);
    }
}