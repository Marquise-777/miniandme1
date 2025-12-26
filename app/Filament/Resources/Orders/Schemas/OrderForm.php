<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('order_date')
                    ->required(),
                TextInput::make('client_name')
                    ->default(null),
                TextInput::make('client_contact')
                    ->default(null),
                TextInput::make('sub_total')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('vat')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('discount')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('grand_total')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('paid')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('due')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('payment_type')
                    ->numeric()
                    ->default(null),
                TextInput::make('payment_status')
                    ->numeric()
                    ->default(null),
                TextInput::make('payment_place')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('gstn')
                    ->default(null),
                TextInput::make('order_status')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
