<?php

namespace App\Filament\Resources\ItemVariants\Pages;

use App\Filament\Resources\ItemVariants\ItemVariantResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Item_Variant;
use Illuminate\Validation\ValidationException;

class CreateItemVariant extends CreateRecord
{
    protected static string $resource = ItemVariantResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Get sizes and colors from form state
        $formState = $this->form->getState();
        $sizeIds = $formState['sizes'] ?? [];
        $colorIds = $formState['colors'] ?? [];

        // Check for duplicate combination
        if (!empty($sizeIds) && !empty($colorIds)) {
            if (Item_Variant::combinationExists(
                $data['item_id'],
                $sizeIds,
                $colorIds
            )) {
                throw ValidationException::withMessages([
                    'sizes' => 'This size & color combination already exists for this item.',
                ]);
            }
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        // Get sizes and colors from form state
        $formState = $this->form->getState();
        $sizeIds = $formState['sizes'] ?? [];
        $colorIds = $formState['colors'] ?? [];

        // Generate and save SKU only if it's empty
        if (empty($this->record->sku) && !empty($sizeIds) && !empty($colorIds)) {
            $sku = Item_Variant::generateSku(
                $this->record->item_id,
                $sizeIds,
                $colorIds
            );

            $this->record->update(['sku' => $sku]);
        }

        // Sync relationships
        if (!empty($sizeIds)) {
            $this->record->sizes()->sync($sizeIds);
        }
        if (!empty($colorIds)) {
            $this->record->colors()->sync($colorIds);
        }
    }
}
