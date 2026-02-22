<?php

namespace App\Filament\Resources\ProductIns\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ProductInForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Select::make('product_item_id')
                    ->relationship('productItem', 'name')
                    ->required(),
                Select::make('source_id')
                    ->relationship('source', 'name')
                    ->required(),
                DatePicker::make('in_date')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
            ]);
    }
}
