<?php

namespace App\Filament\Resources\Inventories\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InventoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        Grid::make()
                            ->columns([
                                'default' => 1,
                                'sm' => 2
                            ])
                            ->schema([
                                TextInput::make('inventory_code')
                                    ->required()
                                    ->unique(ignoreRecord: true),
                                TextInput::make('name')
                                    ->required(),
                            ]),

                    ]),
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        Grid::make()
                            ->columns([
                                'default' => 1,
                                'sm' => 3,
                                'lg' => 3

                            ])
                            ->schema([
                                Select::make('category_id')
                                    ->native(false)
                                    ->relationship('category', 'name')
                                    ->required(),
                                Select::make('unit_id')
                                    ->native(false)
                                    ->relationship('unit', 'name')
                                    ->required(),
                                TextInput::make('stock')
                                    ->required()
                                    ->numeric()
                                    ->default(0),
                            ]),

                    ]),
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        RichEditor::make('description'),
                    ])
            ]);
    }
}
