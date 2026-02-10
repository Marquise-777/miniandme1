<?php

namespace App\Filament\Resources\Items;

use App\Filament\Resources\Items\Pages\CreateItem;
use App\Filament\Resources\Items\Pages\EditItem;
use App\Filament\Resources\Items\Pages\ListItems;
use App\Filament\Resources\Items\Schemas\ItemForm;
use App\Filament\Resources\Items\Tables\ItemsTable;
use App\Models\Item;
use BackedEnum;
use Filament\Navigation\NavigationItem;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ItemResource extends Resource
{
    protected static ?string $model = Item::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $recordTitleAttribute = 'item_name';

    public static function canViewAny(): bool
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }


    protected static ?string $navigationLabel = 'Items';



    public static function getNavigationItems(): array
    {
        return [
            ...parent::getNavigationItems(),

            NavigationItem::make('New Order')
                ->group('Quick Links')
                ->icon('heroicon-o-clipboard-document-check')
                ->url(\App\Filament\Resources\Orders\OrderResource::getUrl('create')),
            NavigationItem::make('New Item')
                ->group('Quick Links')
                ->icon('heroicon-o-plus')
                ->url(static::getUrl('create')),

            NavigationItem::make('New Item Variant')
                ->group('Quick Links')
                ->icon('heroicon-o-squares-plus')
                ->url(\App\Filament\Resources\ItemVariants\ItemVariantResource::getUrl('create')),

            NavigationItem::make('New Category')
                ->group('Quick Links')
                ->icon('heroicon-o-tag')
                ->url(\App\Filament\Resources\Categories\CategoryResource::getUrl('create')),

            NavigationItem::make('New Size')
                ->group('Quick Links')
                ->icon('heroicon-o-arrows-pointing-out')
                ->url(\App\Filament\Resources\Sizes\SizeResource::getUrl('create')),

            NavigationItem::make('New Color')
                ->group('Quick Links')
                ->icon('heroicon-o-swatch')
                ->url(\App\Filament\Resources\Colors\ColorResource::getUrl('create')),
        ];
    }


    public static function form(Schema $schema): Schema
    {
        return $schema->schema(ItemForm::getSchema());
    }

    public static function table(Table $table): Table
    {
        return ItemsTable::configure($table);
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
            'index' => ListItems::route('/'),
            'create' => CreateItem::route('/create'),
            'edit' => EditItem::route('/{record}/edit'),
        ];
    }
}
