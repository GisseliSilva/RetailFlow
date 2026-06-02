<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PrateleiraResource\Pages;
use App\Models\Prateleira;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PrateleiraResource extends Resource
{
    protected static ?string $model = Prateleira::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Prateleira';

    protected static ?string $modelLabel = 'Prateleira';

    protected static ?string $pluralModelLabel = 'Prateleiras';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Produto')
                    ->schema([
                        Forms\Components\Select::make('produto_id')
                            ->label('Produto')
                            ->relationship('produto', 'nome')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Especificidades do Produto')
                    ->schema([
                        Forms\Components\Select::make('categoria')
                            ->label('Categoria')
                            ->options([
                                'bebida' => 'Bebida',
                                'salgado' => 'Salgado',
                                'doce' => 'Doce',
                            ])
                            ->required(),

                        Forms\Components\DatePicker::make('data_validade')
                            ->label('Data de Validade')
                            ->displayFormat('d/m/Y'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('produto.nome')  // ← corrigido
                    ->label('Produto')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('categoria')
                    ->label('Categoria')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'bebida' => 'info',
                        'salgado' => 'warning',
                        'doce' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('data_validade')
                    ->label('Validade')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPrateleiras::route('/'),
            'create' => Pages\CreatePrateleira::route('/create'),
            'edit'   => Pages\EditPrateleira::route('/{record}/edit'),
        ];
    }
}