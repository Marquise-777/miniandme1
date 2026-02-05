<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['sub_total']   = $data['sub_total'] ?? 0;
        $data['discount']   = $data['discount'] ?? 0;
        $data['grand_total'] = $data['grand_total'] ?? 0;
        $data['paid']       = $data['paid'] ?? 0;
        $data['due']        = $data['due'] ?? 0;

        return $data;
    }

    protected function beforeCreate(): void
    {
        foreach ($this->data['items'] as $item) {
            $combo = \App\Models\ItemVariantCombination::find(
                $item['item_variant_combination_id']
            );

            if (! $combo) {
                throw new \Exception('Invalid variant selected.');
            }

            if ($item['quantity'] > $combo->stock) {
                throw new \Exception(
                    "Insufficient stock for {$combo->sku}. Available: {$combo->stock}"
                );
            }
        }
    }
    protected function afterCreate(): void
    {
        foreach ($this->record->items as $item) {
            $combo = \App\Models\ItemVariantCombination::find(
                $item->item_variant_combination_id
            );

            $combo->decrement('stock', $item->quantity);
        }
    }
}
