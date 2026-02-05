<?php

namespace App\Filament\Resources\ItemVariantCombinations\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ItemVariantCombinationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('item_variant_id')
                    ->required()
                    ->numeric(),
                TextInput::make('size_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('color_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('sku')
                    ->label('SKU')
                    ->required(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
