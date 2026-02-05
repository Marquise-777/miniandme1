<?php

namespace App\Filament\Resources\ItemVariantCombinations\Pages;

use App\Filament\Resources\ItemVariantCombinations\ItemVariantCombinationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditItemVariantCombination extends EditRecord
{
    protected static string $resource = ItemVariantCombinationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
