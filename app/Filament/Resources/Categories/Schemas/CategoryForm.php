<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function getSchema(): array
    {
        return [
            TextInput::make('name')
                ->required(),
            Toggle::make('active')
                ->required()
                ->default(true),
        ];
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components(self::getSchema());
    }
}
