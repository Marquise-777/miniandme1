<?php

namespace App\Filament\Resources\Items\Pages;

use App\Filament\Resources\Items\ItemResource;
use App\Filament\Resources\Items\Schemas\ItemForm;
use App\Models\Item;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListItems extends ListRecords
{
    protected static string $resource = ItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->model(Item::class)
                ->form(ItemForm::getSchema())
                ->modalHeading('Create New Item')
                ->modalSubmitActionLabel('Create Item'),
        ];
    }
}
