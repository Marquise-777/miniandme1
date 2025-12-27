<?php

namespace App\Filament\Resources\ItemVariants\Schemas;

use App\Models\Item;
use App\Models\ItemVariant;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\MultiSelect;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Schemas\Components\Grid as ComponentsGrid;
use Filament\Tables\Columns\Layout\Grid as LayoutGrid;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

class ItemVariantForm
{
    public static function schema(): array
    {
        return [
            ComponentsGrid::make(2)->schema([

                Select::make('item_id')
                    ->label('Item')
                    ->relationship('item', 'item_name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('sku')
                    ->helperText('Auto-generated'),

            ]),

            ComponentsGrid::make(2)->schema([

                MultiSelect::make('sizes')
                    ->relationship('sizes', 'name')
                    ->label('Sizes')
                    ->preload()
                    ->searchable()
                    ->required(),


                MultiSelect::make('colors')
                    ->relationship('colors', 'name')
                    ->label('Colors')
                    ->preload()
                    ->searchable()
                    ->required(),



            ]),

            ComponentsGrid::make(2)->schema([

                TextInput::make('price')
                    ->numeric()
                    ->required()
                    ->prefix('₹'),

                TextInput::make('stock')
                    ->numeric()
                    ->default(0)
                    ->required(),

            ]),
        ];
    }
}
