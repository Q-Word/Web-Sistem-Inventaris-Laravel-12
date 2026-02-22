<?php

namespace App\Filament\Resources\ProductOuts;

use App\Filament\Resources\ProductOuts\Pages\CreateProductOut;
use App\Filament\Resources\ProductOuts\Pages\EditProductOut;
use App\Filament\Resources\ProductOuts\Pages\ListProductOuts;
use App\Filament\Resources\ProductOuts\Schemas\ProductOutForm;
use App\Filament\Resources\ProductOuts\Schemas\ProductOutInfolist;
use App\Filament\Resources\ProductOuts\Tables\ProductOutsTable;
use App\Models\ProductOut;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ProductOutResource extends Resource
{
    protected static ?string $model = ProductOut::class;

    protected static ?string $navigationParentItem = 'Product Items';

    protected static string | UnitEnum | null $navigationGroup = 'Management';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowUpTray;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return ProductOutForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductOutsTable::configure($table);
    }

    // public static function infolist(Schema $schema): Schema
    // {
    //     return ProductOutInfolist::configure($schema);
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
            'index' => ListProductOuts::route('/'),
            'create' => CreateProductOut::route('/create'),
            'edit' => EditProductOut::route('/{record}/edit'),
        ];
    }
}
