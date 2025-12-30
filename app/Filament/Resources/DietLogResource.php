<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DietLogResource\Pages;
use App\Filament\Resources\DietLogResource\RelationManagers;
use App\Models\DietLog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DietLogResource extends Resource
{
    protected static ?string $model = DietLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // 1. 選擇會員 (下拉選單)
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name') // 關聯到 User 模型，顯示 name
                    ->label('會員')
                    ->searchable() // 可搜尋名字
                    ->preload()    // 預先載入清單
                    ->required(),

                // 2. 熱量輸入
                Forms\Components\TextInput::make('estimated_calories')
                    ->label('估算熱量 (kcal)')
                    ->numeric()
                    ->required(),

                // 3. 圖片上傳 (支援拖拉)
                Forms\Components\FileUpload::make('image_path')
                    ->label('食物照片')
                    ->image()             // 限制只能傳圖片
                    ->directory('diet-logs') // 存到 storage/app/public/diet-logs
                    ->columnSpanFull()    // 讓圖片欄位佔滿整行 (好看)
                    ->required(),

                // 4. AI 回應
                Forms\Components\Textarea::make('ai_response')
                    ->label('AI 教練回應')
                    ->rows(5)             // 高度 5 行
                    ->columnSpanFull(),   // 佔滿整行
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // 1. 顯示上傳者 (關聯 User)
                Tables\Columns\TextColumn::make('user.name')
                    ->label('會員名稱')
                    ->sortable()
                    ->searchable(),

                // 2. 顯示食物照片 (重點功能)
                Tables\Columns\ImageColumn::make('image_path')
                    ->label('食物照片')
                    ->disk('public') // 確保讀取 public disk
                    ->circular() // 圓形縮圖 (如果不喜歡圓的，可以改 .square())
                    ->visibility('private'), // 圖片預覽權限設定

                // 3. 顯示估算熱量
                Tables\Columns\TextColumn::make('estimated_calories')
                    ->label('熱量 (kcal)')
                    ->sortable()
                    ->badge() // 用徽章樣式顯示
                    ->color(fn (string $state): string => match (true) {
                        $state > 800 => 'danger',   // 超過 800卡 顯示紅色
                        $state > 500 => 'warning',  // 超過 500卡 顯示黃色
                        default => 'success',       // 其他顯示綠色
                    }),

                // 4. 顯示 AI 回應 (只顯示前 30 個字，點開看更多)
                Tables\Columns\TextColumn::make('ai_response')
                    ->label('教練回應')
                    ->limit(30)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        return $column->getState();
                    }),

                // 5. 建立時間
                Tables\Columns\TextColumn::make('created_at')
                    ->label('上傳時間')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true), // 預設隱藏，可在右上角打開
            ])
            ->defaultSort('created_at', 'desc'); // 預設最新的在最上面
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDietLogs::route('/'),
            'create' => Pages\CreateDietLog::route('/create'),
            'edit' => Pages\EditDietLog::route('/{record}/edit'),
        ];
    }
}
