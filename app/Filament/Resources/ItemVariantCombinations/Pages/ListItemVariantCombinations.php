<?php

namespace App\Filament\Resources\ItemVariantCombinations\Pages;

use App\Filament\Resources\ItemVariantCombinations\ItemVariantCombinationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListItemVariantCombinations extends ListRecords
{
    protected static string $resource = ItemVariantCombinationResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
