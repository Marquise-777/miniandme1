<?php

namespace App\Filament\Resources\Colors\Pages;

use App\Filament\Resources\Colors\ColorResource;
use App\Filament\Resources\Colors\Schemas\ColorForm;
use App\Models\Color;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListColors extends ListRecords
{
    protected static string $resource = ColorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->model(Color::class)
                ->form(ColorForm::getSchema())
                ->modalHeading('Create New Color')
                ->modalSubmitActionLabel('Create Color'),
        ];
    }
}
