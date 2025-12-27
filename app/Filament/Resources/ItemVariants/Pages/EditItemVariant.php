<?php

namespace App\Filament\Resources\ItemVariants\Pages;

use App\Filament\Resources\ItemVariants\ItemVariantResource;
use Filament\Actions\DeleteAction;
use App\Models\Item_Variant;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditItemVariant extends EditRecord
{
    protected static string $resource = ItemVariantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Get sizes and colors from form state
        $formState = $this->form->getState();
        $sizeIds = $formState['sizes'] ?? [];
        $colorIds = $formState['colors'] ?? [];

        // Check for duplicate combination (excluding current record)
        if (!empty($sizeIds) && !empty($colorIds)) {
            if (Item_Variant::combinationExists(
                $data['item_id'],
                $sizeIds,
                $colorIds,
                $this->record->id
            )) {
                throw ValidationException::withMessages([
                    'sizes' => 'This size & color combination already exists for this item.',
                ]);
            }
        }

        return $data;
    }

    protected function afterSave(): void
    {
        // Get sizes and colors from form state
        $formState = $this->form->getState();
        $sizeIds = $formState['sizes'] ?? [];
        $colorIds = $formState['colors'] ?? [];

        // Sync relationships
        if (!empty($sizeIds)) {
            $this->record->sizes()->sync($sizeIds);
        }
        if (!empty($colorIds)) {
            $this->record->colors()->sync($colorIds);
        }
    }
}
