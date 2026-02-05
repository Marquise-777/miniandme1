<?php

namespace App\Filament\Resources\ItemVariants\Pages;

use App\Filament\Resources\ItemVariants\ItemVariantResource;
use App\Models\ItemVariantCombination;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditItemVariant extends EditRecord
{
    protected static string $resource = ItemVariantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('generateCombinations')
                ->label('Generate Combinations')
                ->requiresConfirmation()
                ->action(function () {
                    $variant = $this->record;

                    if ($variant->sizes->isEmpty() || $variant->colors->isEmpty()) {
                        Notification::make()
                            ->title('Please select sizes and colors first')
                            ->danger()
                            ->send();

                        return;
                    }

                    foreach ($variant->sizes as $size) {
                        foreach ($variant->colors as $color) {
                            ItemVariantCombination::firstOrCreate(
                                [
                                    'item_variant_id' => $variant->id,
                                    'size_id' => $size->id,
                                    'color_id' => $color->id,
                                ],
                                [
                                    'sku' => strtoupper(
                                        ($variant->sku ?? 'VAR-' . $variant->id)
                                            . '-' . $size->name
                                            . '-' . $color->name
                                    ),
                                    'price' => $variant->price ?? 0,
                                    'stock' => 0,
                                    'is_active' => true,
                                ]
                            );
                        }
                    }

                    Notification::make()
                        ->title('Variant combinations generated')
                        ->success()
                        ->send();
                }),
        ];
    }
}
