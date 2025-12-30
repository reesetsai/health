<?php

namespace App\Models;

// 1. 引入這兩個 class
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'provider_id',

        // --- 身體數值 (你原有的 + 新增的) ---
        'gender',           // male, female, other
        'height',           // float
        'weight',           // float
        'body_fat',         // float
        'birth_year',       // int (新增)
        'activity_multiplier', // decimal (新增)
        'daily_tdee_target',   // int (新增)

        // --- 設定類 ---
        'goal',
        'coach_type',
        'is_admin',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function dietLogs(): HasMany
    {
        return $this->hasMany(DietLog::class);
    }

    // 3. 加入這個函式來控制權限
    public function canAccessPanel(Panel $panel): bool
    {
        // 只有 role 是 admin 或 manager 的人可以進入 Filament 後台
        return in_array($this->role, ['admin', 'manager']);
    }

    /**
     * 計算並儲存 TDEE
     * @return int
     */
    public function calculateAndSaveTDEE()
    {
        // 1. 計算年齡
        $currentYear = date("Y");
        // 如果沒有生日，預設 25 歲 (防呆)
        $age = $this->birth_year ? ($currentYear - $this->birth_year) : 25;

        $bmr = 0;

        // 2. 計算 BMR
        // 優先使用 Katch-McArdle (若有體脂率且大於0)
        if ($this->body_fat && $this->body_fat > 0) {
            $leanBodyMass = $this->weight * (1 - ($this->body_fat / 100));
            $bmr = 370 + (21.6 * $leanBodyMass);
        } else {
            // 使用 Mifflin-St Jeor
            $bmr = (10 * $this->weight) + (6.25 * $this->height) - (5 * $age);

            // 處理性別修正
            if ($this->gender === 'female') {
                $bmr -= 161;
            } else {
                // 男性 ('male') 或 其他 ('other') 都用男性公式 (因為男性公式是基礎值+5，比較中性)
                $bmr += 5;
            }
        }

        // 3. 計算 TDEE 並四捨五入
        $this->daily_tdee_target = round($bmr * $this->activity_multiplier);

        // 4. 存檔
        $this->save();

        return $this->daily_tdee_target;
    }
}
