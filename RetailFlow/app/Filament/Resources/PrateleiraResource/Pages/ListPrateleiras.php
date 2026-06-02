<?php

namespace App\Filament\Resources\PrateleiraResource\Pages;

use App\Filament\Resources\PrateleiraResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPrateleiras extends ListRecords
{
    protected static string $resource = PrateleiraResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}