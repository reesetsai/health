<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DietLogController extends Controller
{
    public function index()
    {
        // 取得目前使用者的紀錄，按時間倒序排列
        $logs = auth()->user()
            ->dietLogs()
            ->latest() // 等同於 orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('History', [
            'logs' => $logs
        ]);
    }

    // 顯示上傳頁面
    public function create()
    {
        return Inertia::render('Upload');
    }

    // 處理表單送出 (儲存照片)
    public function store(Request $request)
    {
        // 1. 驗證欄位
        $request->validate([
            'image' => ['required', 'image', 'max:10240'], // 最大 10MB
            'coach_type' => ['required', 'in:positive,meme'],
        ]);

        // 2. 儲存圖片到 public storage
        // 檔案會存在 storage/app/public/diet-logs
        $path = $request->file('image')->store('diet-logs', 'public');

        // 3. 寫入資料庫 (先寫入假熱量，之後接 AI 再改)
        auth()->user()->dietLogs()->create([
            'image_path' => $path,
            'coach_type' => $request->coach_type,
            'estimated_calories' => 0, // 暫時填 0，代表等待計算
            'ai_response' => 'AI 正在分析中...',
        ]);

        // 4. 完成後跳轉回首頁或歷史頁面
        return redirect()->route('dashboard')->with('success', '上傳成功！');
    }
}