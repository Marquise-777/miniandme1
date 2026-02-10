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
                ->label('Categories')
                ->relationship('categories', 'name')
                ->multiple()
                ->searchable()
                ->preload()

                // 👇 THIS IS THE KEY PART
                ->createOptionForm([
                    TextInput::make('name')
                        ->label('Category name')
                        ->required()
                        ->unique(ignoreRecord: true),
                ])

                ->createOptionUsing(function (array $data) {
                    return \App\Models\Category::create($data)->id;
                }),

            Toggle::make('active')
                ->default(true),
        ];
    }
}
