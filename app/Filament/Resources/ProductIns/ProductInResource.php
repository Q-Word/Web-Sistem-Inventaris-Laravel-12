<?php

namespace App\Filament\Resources\ProductIns;

use App\Filament\Resources\ProductIns\Pages\CreateProductIn;
use App\Filament\Resources\ProductIns\Pages\EditProductIn;
use App\Filament\Resources\ProductIns\Pages\ListProductIns;
use App\Filament\Resources\ProductIns\Schemas\ProductInForm;
use App\Filament\Resources\ProductIns\Tables\ProductInsTable;
use App\Models\ProductIn;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use App\Filament\Resources\ProductIns\Schemas\ProductInInfolist;

class ProductInResource extends Resource
{
    protected static ?string $model = ProductIn::class;

    protected static ?string $navigationParentItem = 'Product Items';

    protected static string | UnitEnum | null $navigationGroup = 'Management';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowDownTray;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return ProductInForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductInsTable::configure($table);
    }

    // public static function infolist(Schema $schema): Schema
    // {
    //     return ProductInInfolist::configure($schema);
    // }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProductIns::route('/'),
            'create' => CreateProductIn::route('/create'),
            'edit' => EditProductIn::route('/{record}/edit'),
        ];
    }
}
