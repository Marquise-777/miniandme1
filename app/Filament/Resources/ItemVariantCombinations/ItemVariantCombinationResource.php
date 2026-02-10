<?php

namespace App\Filament\Resources\ItemVariantCombinations;

use App\Filament\Resources\ItemVariantCombinations\Pages\CreateItemVariantCombination;
use App\Filament\Resources\ItemVariantCombinations\Pages\EditItemVariantCombination;
use App\Filament\Resources\ItemVariantCombinations\Pages\ListItemVariantCombinations;
use App\Filament\Resources\ItemVariantCombinations\Schemas\ItemVariantCombinationForm;
use App\Filament\Resources\ItemVariantCombinations\Tables\ItemVariantCombinationsTable;
use App\Models\ItemVariantCombination;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ItemVariantCombinationResource extends Resource
{
    protected static ?string $model = ItemVariantCombination::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Products';

    

    public static function form(Schema $schema): Schema
    {
        return ItemVariantCombinationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ItemVariantCombinationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListItemVariantCombinations::route('/'),
            // 'create' => CreateItemVariantCombination::route('/create'),
            'edit' => EditItemVariantCombination::route('/{record}/edit'),
        ];
    }
    public static function canCreate(): bool
    {
        return false;
    }
    protected static bool $shouldRegisterNavigation = false;
}
