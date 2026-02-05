<?php

namespace App\Filament\Resources\ItemVariants\RelationManagers;

use Filament\Tables;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Columns\ToggleColumn;

class ItemVariantCombinationsRelationManager extends RelationManager
{
    protected static string $relationship = 'combinations';

    protected static ?string $title = 'Variant Combinations';

    public function table(\Filament\Tables\Table $table): \Filament\Tables\Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('size.name')
                    ->label('Size')
                    ->badge(),

                \Filament\Tables\Columns\TextColumn::make('color.name')
                    ->label('Color')
                    ->badge(),

                \Filament\Tables\Columns\TextInputColumn::make('price')
                    ->inputMode('decimal')
                    ->rules(['numeric', 'min:0'])
                    ->prefix('₹'),


                \Filament\Tables\Columns\TextInputColumn::make('stock')
                    ->inputMode('numeric')
                    ->rules(['integer', 'min:0']),

                \Filament\Tables\Columns\ToggleColumn::make('is_active'),
            ])
            ->headerActions([])   // no create
            ->actions([])         // no row actions
            ->bulkActions([]);    // no delete
    }
}
