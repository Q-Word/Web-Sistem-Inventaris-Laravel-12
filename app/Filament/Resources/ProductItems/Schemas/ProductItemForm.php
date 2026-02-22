<?php

namespace App\Filament\Resources\ProductItems\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ProductItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('inventory_id')
                    ->relationship('inventory', 'name')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('registration_number')
                    ->required()
                    ->numeric(),
                TextInput::make('brand')
                    ->required(),
                TextInput::make('type')
                    ->required(),
                TextInput::make('size')
                    ->required(),
                TextInput::make('material')
                    ->required(),
                DatePicker::make('production_date')
                    ->required(),
                TextInput::make('nomor_pabrik'),
                TextInput::make('nomor_rangka'),
                TextInput::make('nomor_mesin'),
                TextInput::make('nomor_polisi'),
                TextInput::make('nomor_bpkb'),
                Select::make('source_id')
                    ->relationship('source', 'name')
                    ->required(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                Textarea::make('description')
                    ->columnSpanFull(),
                Select::make('status')
                    ->options(['available' => 'Available', 'unavailable' => 'Unavailable'])
                    ->default('available')
                    ->required(),
            ]);
    }
}
