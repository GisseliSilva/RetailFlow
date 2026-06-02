<?php

namespace App\Filament\Resources\PrateleiraResource\Pages;

use App\Filament\Resources\PrateleiraResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Produto; 
use Filament\Notifications\Notification;

class CreatePrateleira extends CreateRecord
{
    protected static string $resource = PrateleiraResource::class;

    protected function beforeCreate(): void
    {
        $data = $this->data;
        $produto = Produto::find($data['produto_id']); 
        $quantidade = $data['quantidade'] ?? 0;
        $tipo = $data['tipo'] ?? 0;

        if (!$produto) {
            Notification::make()
                ->title('Produto não encontrado')
                ->body('Selecione um produto válido.')
                ->danger()
                ->send();

            $this->halt();
        }

        if ($tipo === 'saida' && $quantidade > $produto->quantidade) { 
            Notification::make()
                ->title('Estoque insuficiente')
                ->body("Estoque de '{$produto->nome}' é de apenas {$produto->quantidade} unidades.")
                ->danger()
                ->send();

            $this->halt();
        }
    }

    protected function afterCreate(): void
    {
        $prateleira = $this->getRecord();
        $produto = $prateleira->produto; 

        if ($prateleira->tipo === 'entrada') {
            $produto->increment('quantidade'); 
        } else {
            $produto->decrement('quantidade'); 
        }
    }
}