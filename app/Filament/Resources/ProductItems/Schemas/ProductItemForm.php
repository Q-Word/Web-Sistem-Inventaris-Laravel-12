<?php

namespace App\Filament\Resources\ProductItems\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use App\Models\Inventory;
use Filament\Support\RawJs;
use Illuminate\Validation\Rules\Unique;
use Filament\Schemas\Components\Utilities\Get;

class ProductItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpanFull()
                    ->schema([]),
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
                                Select::make('inventory_id')
                                    ->native(false)
                                    ->relationship('inventory', 'name')
                                    ->searchable()
                                    // ->getSearchResultsUsing(fn(string $query) => Inventory::where('inventory_code', 'like', "%{$query}%")->orWhere('name', 'like', "%{$query}%")->pluck('inventory_code', 'id'))
                                    // ->getOptionLabelUsing(fn($value) => Inventory::find($value)?->inventory_code . ' — ' . Inventory::find($value)?->name)
                                    ->preload()
                                    ->getOptionLabelFromRecordUsing(fn($record) => $record->inventory_code . ' : ' . $record->name)
                                    ->required(),
                                TextInput::make('name')
                                    ->required(),
                                TextInput::make('registration_number')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->gt(0)
                                    ->unique(ignoreRecord:true, modifyRuleUsing: fn (Unique $rule, Get $get) =>
                                        $rule->where('inventory_id', $get('inventory_id'))
                                    ),
                            ]),
                    ]),
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        Grid::make()
                            ->columns([
                                'default' => 1,
                                'sm' => 2,
                                'lg' => 2
                            ])
                            ->schema([
                                TextInput::make('brand')
                                    ->required(),
                                TextInput::make('type')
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
                                TextInput::make('size')
                                    ->required(),
                                TextInput::make('material')
                                    ->required(),
                                DatePicker::make('production_date')
                                    ->required(),
                            ]),
                    ]),
                Section::make('Khusus Kendaraan')
                    ->columnSpanFull()
                    ->collapsed()
                    ->schema([
                        TextInput::make('nomor_pabrik'),
                        TextInput::make('nomor_rangka'),
                        TextInput::make('nomor_mesin'),
                        TextInput::make('nomor_polisi'),
                        TextInput::make('nomor_bpkb'),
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
                                Select::make('source_id')
                                    ->native(false)
                                    ->preload()
                                    ->searchable()
                                    ->relationship('source', 'name')
                                    ->required(),
                                TextInput::make('price')
                                    ->required()
                                    ->prefix('Rp ')
                                    ->placeholder('x.xxx.xxx')
                                    // ->mask(RawJs::make('$money($input, \',\', \'.\', 0)'))
                                    // ->stripCharacters(".")
                                    ->numeric()
                                    ->minValue(1000)
                                    ->gt(0)
                                    ->validationMessages([
                                        'gt' => 'Nilai :attribute harus lebih dari 0',
                                    ])
                                    // ->dehydrateStateUsing(fn($state) => $state ? str_replace(['.', ','], ['', '.'], $state) : null)
                                    // ->formatStateUsing(fn($state) => $state ? number_format($state, 0, ',', '.') : '')
                                    ,
                                Select::make('status')
                                    ->native(false)
                                    ->options([
                                        'available' => 'Available',
                                        'unavailable' => 'Unavailable',
                                    ])
                                    ->default('available')
                                    ->disabled()
                                    ->saved(false),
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
