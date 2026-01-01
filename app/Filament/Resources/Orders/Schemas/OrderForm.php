<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Item_Variant;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Grid;
use Filament\Forms\Form;
use Filament\Schemas\Components\Grid as ComponentsGrid;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;


class OrderForm
{
    public static function schema(): array
    {
        return [
            // header, repeater, totals (unchanged)
            /* =====================
             * Order Header
             * ===================== */
            ComponentsGrid::make(3)->schema([
                DatePicker::make('order_date')
                    ->default(now())
                    ->required(),

                TextInput::make('client_name'),

                TextInput::make('client_contact'),
            ]),

            /* =====================
             * Order Items
             * ===================== */
            Repeater::make('items')
                ->relationship()
                ->label('Order Items')
                ->schema([
                    Select::make('item_variant_id')
                        ->label('Product')
                        ->relationship('itemVariant', 'id')
                        ->searchable()
                        ->preload()
                        ->getOptionLabelFromRecordUsing(
                            fn($record) => $record->display_name
                        )
                        ->afterStateUpdated(function ($state, callable $set) {
                            $variant = Item_Variant::find($state);

                            if ($variant) {
                                $set('rate', $variant->price);
                                $set('available_stock', $variant->stock);
                                $set('quantity', 1);
                                $set('total', $variant->price);
                            }
                        })
                        ->required(),

                    TextInput::make('rate')
                        ->disabled()
                        ->dehydrated(),

                    TextInput::make('available_stock')
                        ->label('Available')
                        ->disabled()
                        ->dehydrated(false),

                    TextInput::make('quantity')
                        ->numeric()
                        ->default(1)
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $get, callable $set) {
                            $rate = $get('rate') ?? 0;
                            $set('total', $rate * (int) $state);
                        })
                        ->required(),

                    TextInput::make('total')
                        ->disabled()
                        ->dehydrated(),
                ])
                ->columns(5)
                ->reactive(),

            /* =====================
             * Totals
             * ===================== */
            ComponentsGrid::make(3)->schema([
                TextInput::make('sub_total')
                    ->disabled()
                    ->dehydrated()
                    ->default(0),

                TextInput::make('discount')
                    ->numeric()
                    ->default(0)
                    ->reactive(),

                TextInput::make('grand_total')
                    ->disabled()
                    ->dehydrated(),
            ]),

            ComponentsGrid::make(3)->schema([
                TextInput::make('paid')
                    ->numeric()
                    ->default(0)
                    ->reactive(),

                TextInput::make('due')
                    ->disabled()
                    ->dehydrated(),

                Select::make('payment_type')
                    ->options([
                        'cash' => 'Cash',
                        'online' => 'Online',
                    ])
                    ->required(),
            ]),
        ];
    }
}
