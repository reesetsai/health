<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // 記得引入這個

class DietLog extends Model
{
    use HasFactory;

    // 允許批量寫入的欄位
    protected $fillable = ['user_id', 'image_path', 'estimated_calories', 'ai_response'];

    // 建立與 User 的關聯
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}