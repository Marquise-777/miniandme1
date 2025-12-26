<?php

namespace App\Filament\Resources\Sizes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SizeForm
{
    public static function getSchema(): array
    {
        return [
            TextInput::make('name')
                ->required(),
            
        ];
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components(self::getSchema());
    }
}
