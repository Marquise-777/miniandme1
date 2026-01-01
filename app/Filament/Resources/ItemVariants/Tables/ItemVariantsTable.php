<?php

namespace App\Filament\Resources\ItemVariants\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;

class ItemVariantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('item.item_image')
                    ->label('Image')
                    ->square()
                    ->height(50)
                    ->toggleable(),

                TextColumn::make('item.item_name')
                    ->label('Item')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('display_name')
                    ->label('Variant')
                    ->wrap(),

                BadgeColumn::make('sizes.name')
                    ->label('Sizes')
                    ->separator(', ')
                    ->color('gray'),

                BadgeColumn::make('colors.name')
                    ->label('Colors')
                    ->separator(', ')
                    ->color('info'),

                TextColumn::make('sku')
                    ->label('SKU')
                    ->copyable()
                    ->toggleable(),

                TextColumn::make('price')
                    ->money('INR')
                    ->sortable(),

                TextColumn::make('stock')
                    ->sortable(),

                IconColumn::make('active')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
