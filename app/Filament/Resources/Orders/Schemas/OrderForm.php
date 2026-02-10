<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Grid;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Group;
use Filament\Schemas\Components\Section;

class OrderForm
{
    public static function schema(): array
    {
        return [


            TextInput::make('client_name')
                ->label('Customer Name')
                ->required()
                ->maxLength(255),

            TextInput::make('client_contact')
                ->label('Customer Contact')
                ->tel()
                ->required()
                ->maxLength(20),



            Repeater::make('items')
                ->relationship('items')
                ->reactive()
                ->afterStateUpdated(function ($state, callable $get, callable $set) {
                    $subTotal = collect($state)->sum('subtotal');

                    $discount = (float) ($get('discount') ?? 0);
                    $paid = (float) ($get('paid') ?? 0);

                    $grandTotal = max($subTotal - $discount, 0);
                    $due = max($grandTotal - $paid, 0);

                    $set('sub_total', $subTotal);
                    $set('grand_total', $grandTotal);
                    $set('due', $due);
                })
                ->schema([

                    Select::make('item_variant_combination_id')
                        ->label('Variant (Size / Color)')
                        ->options(function () {
                            return \App\Models\ItemVariantCombination::query()
                                ->where('stock', '>', 0)
                                ->whereNotNull('size_id')
                                ->whereNotNull('color_id')
                                ->whereHas('variant.item')
                                ->with(['variant.item', 'size', 'color'])
                                ->get()
                                ->mapWithKeys(fn($combo) => [
                                    $combo->id =>
                                    $combo->variant->item->item_name . ' - ' .
                                        $combo->size->name . '/' .
                                        $combo->color->name .
                                        ' (Stock: ' . $combo->stock . ')',
                                ]);
                        })
                        ->searchable()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            if (! $state) return;

                            $combo = \App\Models\ItemVariantCombination::find($state);
                            if (! $combo) return;

                            $set('price', $combo->price);
                            $set('quantity', 1);
                            $set('subtotal', $combo->price);
                        })
                        ->dehydrated(true)
                        ->required(),
                    TextInput::make('price')
                        ->numeric()
                        ->disabled(),

                    TextInput::make('quantity')
                        ->numeric()
                        ->live()
                        ->default(1)
                        ->minValue(1)
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $get, callable $set) {

                            // 1️⃣ Update row subtotal
                            $price = (float) ($get('price') ?? 0);
                            $rowSubtotal = $price * (int) $state;
                            $set('subtotal', $rowSubtotal);

                            // 2️⃣ Recalculate ORDER totals from ALL rows
                            $items = collect($get('../../items') ?? []);

                            $subTotal = $items->sum('subtotal');

                            $discount = (float) ($get('../../discount') ?? 0);
                            $paid = (float) ($get('../../paid') ?? 0);

                            $grandTotal = max($subTotal - $discount, 0);
                            $due = max($grandTotal - $paid, 0);

                            $set('../../sub_total', $subTotal);
                            $set('../../grand_total', $grandTotal);
                            $set('../../due', $due);
                        })
                        ->required(),


                    TextInput::make('subtotal')
                        ->numeric()
                        ->disabled(),


                ]),

            Section::make('Totals')
                ->schema([
                    TextInput::make('sub_total')
                        ->numeric()
                        ->disabled()
                        ->dehydrated(true),

                    TextInput::make('discount')
                        ->numeric()
                        ->default(0)
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $get, callable $set) {
                            $subTotal = (float) ($get('sub_total') ?? 0);
                            $paid = (float) ($get('paid') ?? 0);

                            $grandTotal = max($subTotal - (float) $state, 0);
                            $due = max($grandTotal - $paid, 0);

                            $set('grand_total', $grandTotal);
                            $set('due', $due);
                        }),

                    TextInput::make('grand_total')
                        ->numeric()
                        ->disabled()
                        ->dehydrated(true),

                    TextInput::make('paid')
                        ->numeric()
                        ->default(0)
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $get, callable $set) {
                            $grandTotal = (float) ($get('grand_total') ?? 0);
                            $set('due', max($grandTotal - (float) $state, 0));
                        }),

                    Select::make('payment_type')
                        ->label('Payment Type')
                        ->options([
                            1 => 'Online',
                            2 => 'Cash',
                            3 => 'Mix',
                        ])
                        ->native(false),

                    TextInput::make('due')
                        ->numeric()
                        ->disabled()
                        ->dehydrated(true),
                ])



        ];
    }
}
