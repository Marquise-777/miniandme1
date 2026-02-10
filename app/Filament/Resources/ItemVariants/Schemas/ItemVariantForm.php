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

                Select::make('sizes')
                    ->label('Sizes')
                    ->relationship('sizes', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload()

                    ->createOptionForm([
                        TextInput::make('name')
                            ->label('Size name')
                            ->required()
                            ->unique(ignoreRecord: true),
                    ])

                    ->createOptionUsing(function (array $data) {
                        return \App\Models\Size::create($data)->id;
                    }),


                Select::make('colors')
                    ->label('Colors')
                    ->relationship('colors', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload()

                    ->createOptionForm([
                        TextInput::make('name')
                            ->label('Color name')
                            ->required()
                            ->unique(ignoreRecord: true),
                    ])

                    ->createOptionUsing(function (array $data) {
                        return \App\Models\Color::create($data)->id;
                    }),



            ]),

            ComponentsGrid::make(2)->schema([

                TextInput::make('price')
                    ->numeric()
                    ->nullable()
                    ->helperText('Default price (can be overridden per combination)')
                    ->prefix('₹'),



            ]),
        ];
    }
}
