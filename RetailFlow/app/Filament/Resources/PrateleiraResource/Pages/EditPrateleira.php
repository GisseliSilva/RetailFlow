<?php

namespace App\Filament\Resources\PrateleiraResource\Pages;

use App\Filament\Resources\PrateleiraResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Models\Medicamento;
use Filament\Notifications\Notification;

class EditPrateleira extends EditRecord
{
    protected static string $resource = PrateleiraResource::class;

    // Guarda os valores originais antes de editar
    protected array $dadosAntigos = [];

    protected function beforeFill(): void
    {
        $prateleira = $this->getRecord();
        $this->dadosAntigos = [
            'tipo'       => $prateleira->tipo,
            'quantidade' => $prateleira->quantidade,
            'produto_id' => $prateleira->produto_id,
        ];
    }

    protected function beforeSave(): void
    {
        $data = $this->data;
        $produto = Produto::find($data['produto_id']);
        $novaQtd = (int) $data['quantidade'];
        $novoTipo = $data['tipo'];

        if (!$produto) {
            Notification::make()
                ->title('Produto não encontrado')
                ->body('Selecione um produto válido.')
                ->danger()
                ->send();

            $this->halt();
        }


        // Verifica se tem estoque para o novo movimento
        if ($novoTipo === 'saida' && $novaQtd > $produto->quantidade) {
            // Reverte a reversão para não deixar o estoque inconsistente
            if ($this->dadosAntigos['tipo'] === 'entrada') {
                $produto->increment('quantidade', $this->dadosAntigos['quantidade']);
            } else {
                $produto->decrement('quantidade', $this->dadosAntigos['quantidade']);
            }

            Notification::make()
                ->title('Estoque insuficiente')
                ->body("Estoque de '{$produto->nome}' é de apenas {$produto->quantidade} unidades.")
                ->danger()
                ->send();

            $this->halt();
        }

        // Aplica o novo movimento
        if ($novoTipo === 'entrada') {
            $produto->increment('quantidade', $novaQtd);
        } else {
            $produto->decrement('quantidade', $novaQtd);
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}