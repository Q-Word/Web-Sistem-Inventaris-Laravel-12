<?php

namespace App\Filament\Resources\ProductOuts\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Carbon\Carbon;

class ProductOutInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components(
                [
                    Grid::make()
                        ->columnSpanFull()
                        ->columns([
                            'default' => 1,
                            'sm' => 1,
                            'lg' => 1,
                        ])
                        ->schema([
                            Section::make()
                                ->columns([
                                    'default' => 1,
                                    'sm' => 2,
                                    'lg' => 2,
                                ])
                                ->schema([
                                    TextEntry::make('user.name')
                                        ->label('Diinput Oleh')
                                        ->color('primary')
                                        ->alignEnd()
                                        ->inlineLabel(),
                                    TextEntry::make('product_item_id')
                                        ->label('Barang')
                                        ->formatStateUsing(function ($record) {
                                            $code = $record->productItem->inventory->inventory_code;
                                            $registrationNum = sprintf('%05d', $record->productItem->registration_number);
                                            // $year = $record->productItem->registration_number;
                                            $year = Carbon::parse($record->productItem->production_date)->year;
                                            $product = $code . '-' . $registrationNum . '-' . $year;

                                            return $product;
                                        })
                                        ->color('primary')
                                        ->alignEnd()
                                        ->inlineLabel(),
                                    TextEntry::make('cause.name')
                                        ->label('Alasan Keluar')
                                        ->color('primary')
                                        ->alignEnd()
                                        ->inlineLabel(),
                                    TextEntry::make('out_date')
                                        ->label('Tanggal Keluar')
                                        ->color('primary')
                                        ->date($format = 'd M Y')
                                        ->alignEnd()
                                        ->sinceTooltip()
                                        ->inlineLabel(),

                                ]),
                            Section::make(function ($record) {
                                $code = $record->productItem->inventory->inventory_code;
                                $registrationNum = sprintf('%05d', $record->productItem->registration_number);
                                // $year = $record->productItem->registration_number;
                                $year = Carbon::parse($record->productItem->production_date)->year;
                                $product = $code . '-' . $registrationNum . '-' . $year;

                                return 'Detail Barang: ' . $product;
                            })
                                ->collapsed()
                                ->columns([
                                    'default' => 1,
                                    'sm' => 1,
                                    'lg' => 1,
                                ])
                                ->schema([
                                    Section::make()
                                        ->columnSpanFull()
                                        ->columns([
                                            'default' => 1,
                                            'sm' => 2,
                                            'lg' => 2
                                        ])
                                        ->schema([
                                            Section::make()
                                                ->columnSpanFull()
                                                ->schema([
                                                    TextEntry::make('productItem.status')
                                                        ->columnSpanFull()
                                                        ->alignEnd()
                                                        ->label('Status')
                                                        ->badge()
                                                        ->size('lg')
                                                        ->color(fn(string $state): string => match ($state) {
                                                            'available' => 'success',
                                                            'unavailable' => 'danger',
                                                            default => 'warning',
                                                        })
                                                        ->inlineLabel(),
                                                ]),
                                            Section::make('Inventory')
                                                ->columns(1)
                                                ->schema([
                                                    TextEntry::make('productItem.inventory.inventory_code')
                                                        ->label('Kode Barang')
                                                        ->color('primary')
                                                        ->alignEnd()
                                                        ->inlineLabel(),
                                                    TextEntry::make('productItem.inventory.name')
                                                        ->label('Nama Inventory')
                                                        ->color('primary')
                                                        ->alignEnd()
                                                        ->inlineLabel(),
                                                    TextEntry::make('productItem.inventory.unit.name')
                                                        ->label('Satuan')
                                                        ->color('primary')
                                                        ->alignEnd()
                                                        ->inlineLabel(),
                                                    TextEntry::make('productItem.inventory.category.name')
                                                        ->label('Kategori')
                                                        ->color('primary')
                                                        ->alignEnd()
                                                        ->inlineLabel(),
                                                    TextEntry::make('productItem.inventory.stock')
                                                        ->label('Stok')
                                                        ->color('primary')
                                                        ->alignEnd()
                                                        ->inlineLabel(),
                                                ]),
                                            Section::make('Barang')
                                                ->columns(1)
                                                ->schema([
                                                    TextEntry::make('productItem.name')
                                                        ->label('Nama Barang')
                                                        ->color('primary')
                                                        ->alignEnd()
                                                        ->inlineLabel(),
                                                    TextEntry::make('productItem.registration_number')
                                                        ->label('Nomor Registrasi')
                                                        ->color('primary')
                                                        ->alignEnd()
                                                        ->formatStateUsing(function ($state, $record) {
                                                            return sprintf('%05d', $state);
                                                        })
                                                        ->inlineLabel(),
                                                    TextEntry::make('productItem.brand')
                                                        ->label('Brand - Tipe')
                                                        ->color('primary')
                                                        ->alignEnd()
                                                        ->formatStateUsing(function ($state, $record) {
                                                            $brand = $record->productItem->brand ?? '-';
                                                            $type = $record->productItem->type ?? '-';
                                                            return $brand . ' - ' . $type;
                                                        })
                                                        ->inlineLabel(),
                                                    TextEntry::make('productItem.size')
                                                        ->label('Ukuran')
                                                        ->color('primary')
                                                        ->alignEnd()
                                                        ->inlineLabel(),
                                                    TextEntry::make('productItem.material')
                                                        ->label('Bahan')
                                                        ->color('primary')
                                                        ->alignEnd()
                                                        ->inlineLabel(),
                                                ]),
                                            Section::make()
                                                ->columns(1)
                                                ->schema([
                                                    TextEntry::make('productItem.source.name')
                                                        ->label('Sumber')
                                                        ->color('primary')
                                                        ->alignEnd()
                                                        ->inlineLabel(),
                                                ]),
                                            Section::make()
                                                ->columns(1)
                                                ->schema([
                                                    TextEntry::make('productItem.price')
                                                        ->label('Harga')
                                                        ->color('primary')
                                                        ->alignEnd()
                                                        ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 2, ',', '.'))
                                                        ->inlineLabel(),
                                                ]),
                                            Section::make()
                                                ->columnSpanFull()
                                                ->columns(1)
                                                ->schema([
                                                    TextEntry::make('productItem.production_date')
                                                        ->label('Tanggal Pengadaan')
                                                        ->color('primary')
                                                        ->date($format = 'd M Y')
                                                        ->columnSpanFull()
                                                        ->alignEnd()
                                                        ->sinceTooltip()
                                                        ->inlineLabel(),
                                                ]),
                                        ]),
                                    Section::make('Khusus Kendaraan')
                                        ->columnSpanFull()
                                        ->collapsed()
                                        ->columns(1)
                                        ->schema([
                                            TextEntry::make('productItem.nomor_pabrik')
                                                ->label('Nomor Pabrikan')
                                                ->color('primary')
                                                ->alignEnd()
                                                ->placeholder('-')
                                                ->inlineLabel(),
                                            TextEntry::make('productItem.nomor_rangka')
                                                ->label('Nomor Rangka')
                                                ->color('primary')
                                                ->alignEnd()
                                                ->placeholder('-')
                                                ->inlineLabel(),
                                            TextEntry::make('productItem.nomor_mesin')
                                                ->label('Nomor Mesin')
                                                ->color('primary')
                                                ->alignEnd()
                                                ->placeholder('-')
                                                ->inlineLabel(),
                                            TextEntry::make('productItem.nomor_polisi')
                                                ->label('Nomor Polisi')
                                                ->color('primary')
                                                ->alignEnd()
                                                ->placeholder('-')
                                                ->inlineLabel(),
                                            TextEntry::make('productItem.nomor_bpkb')
                                                ->label('Nomor BPKB')
                                                ->color('primary')
                                                ->alignEnd()
                                                ->placeholder('-')
                                                ->inlineLabel(),
                                        ]),
                                    Section::make('Keterangan')
                                        ->columnSpanFull()
                                        ->schema([
                                            TextEntry::make('productItem.description')
                                                ->label('Deskripsi')
                                                ->html(),
                                        ]),
                                ]),
                            Section::make()
                                ->columns([
                                    'default' => 1,
                                    'sm' => 1,
                                    'lg' => 1,
                                ])
                                ->schema([
                                    TextEntry::make('description')
                                        ->label('Deskripsi')
                                        ->color('primary')
                                        ->html()
                                        ->placeholder('-'),

                                ]),
                        ]),

                ]
            );
    }
}
