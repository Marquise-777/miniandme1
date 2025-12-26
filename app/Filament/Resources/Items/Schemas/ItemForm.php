<?php

namespace App\Filament\Resources\Items\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;

class ItemForm
{
    public static function getSchema(): array
    {
        return [
            TextInput::make('item_name')
                ->required()
                ->maxLength(255),

            Textarea::make('item_description')
                ->columnSpanFull(),

            FileUpload::make('item_image')
                ->label('Item Image')
                ->image()
                ->directory('items')
                ->imagePreviewHeight(120)
                ->panelAspectRatio('1:1')
                ->panelLayout('compact')
                ->maxSize(1024)
                ->columnSpan(1),


            Select::make('categories')
                ->relationship('categories', 'name')
                ->multiple()
                ->preload()
                ->searchable(),

            Toggle::make('active')
                ->default(true),
        ];
    }
}
