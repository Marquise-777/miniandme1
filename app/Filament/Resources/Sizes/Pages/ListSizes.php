<?php

namespace App\Filament\Resources\Sizes\Pages;

use App\Filament\Resources\Sizes\Schemas\SizeForm;
use App\Filament\Resources\Sizes\SizeResource;
use App\Models\Size;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSizes extends ListRecords
{
    protected static string $resource = SizeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->model(Size::class)
                ->form(SizeForm::getSchema())
                ->modalHeading('Create New Size')
                ->modalSubmitActionLabel('Create Size'),
        ];
    }
}
