<?php

namespace App\Filament\Resources\DietLogResource\Pages;

use App\Filament\Resources\DietLogResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDietLogs extends ListRecords
{
    protected static string $resource = DietLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
