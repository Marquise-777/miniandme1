<?php

namespace App\Filament\Resources\ItemVariants;

use App\Filament\Resources\ItemVariants\Pages\CreateItemVariant;
use App\Filament\Resources\ItemVariants\Pages\EditItemVariant;
use App\Filament\Resources\ItemVariants\Pages\ListItemVariants;
use App\Filament\Resources\ItemVariants\Schemas\ItemVariantForm;
use App\Filament\Resources\ItemVariants\Tables\ItemVariantsTable;
use App\Models\ItemVariant;

use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Models\ItemVariantCombination;
use Filament\Actions;
use Filament\Notifications\Notification;
use App\Filament\Resources\ItemVariants\RelationManagers\ItemVariantCombinationsRelationManager;
use Illuminate\Support\Facades\Auth;

class ItemVariantResource extends Resource
{
    protected static ?string $model = ItemVariant::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquaresPlus;

    protected static ?string $recordTitleAttribute = 'display_name';

    protected static ?string $navigationLabel = 'Item Variants';

    public static function canViewAny(): bool
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }


    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['item', 'sizes', 'colors']);
    }


    public static function form(Schema $schema): Schema
    {
        return $schema->schema(ItemVariantForm::schema());
    }

    public static function table(Table $table): Table
    {
        return ItemVariantsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ItemVariantCombinationsRelationManager::class,
        ];
    }



    public static function getPages(): array
    {
        return [
            'index' => ListItemVariants::route('/'),
            'create' => CreateItemVariant::route('/create'),
            'edit' => EditItemVariant::route('/{record}/edit'),
        ];
    }
}
