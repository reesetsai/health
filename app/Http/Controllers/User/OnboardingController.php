<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OnboardingController extends Controller
{
    // 顯示設定頁面
    public function create()
    {
        return Inertia::render('Onboarding');
    }

    // 儲存並計算
    public function store(Request $request)
    {
        $validated = $request->validate([
            'gender' => 'required|in:male,female',
            'birth_year' => 'required|integer|min:1950|max:'.date('Y'),
            'height' => 'required|numeric|min:100|max:250',
            'weight' => 'required|numeric|min:30|max:200',
            'body_fat' => 'nullable|numeric|min:3|max:50',
            'activity_multiplier' => 'required|numeric',
        ]);

        $user = $request->user();
        $user->fill($validated);
        $user->calculateAndSaveTDEE(); // 呼叫 Model 裡的計算

        // 導回首頁，這次會有 TDEE 了
        return redirect()->route('dashboard');
    }
}