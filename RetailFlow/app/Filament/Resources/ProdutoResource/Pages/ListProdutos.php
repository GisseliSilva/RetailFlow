<?php

namespace App\Filament\Resources\ProdutoResource\Pages; 

use App\Filament\Resources\ProdutoResource;         
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ListRecords\Tab;               
use Illuminate\Database\Eloquent\Builder;                  

class ListProdutos extends ListRecords
{
    protected static string $resource = ProdutoResource::class; 

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Novo Produto')  
                ->icon('heroicon-o-plus'),
        ];
    }

   
}