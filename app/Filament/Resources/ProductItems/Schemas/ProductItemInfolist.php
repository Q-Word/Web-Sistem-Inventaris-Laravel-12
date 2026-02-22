<?php

namespace App\Filament\Resources\ProductItems\Schemas;

use Carbon\Carbon;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductItemInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(function ($record) {
                        $code = $record->inventory->inventory_code;
                        $registrationNum = sprintf('%05d', $record->registration_number);
                        // $year = $record->registration_number;
                        $year = Carbon::parse($record->production_date)->year;
                        $product = $code . '-' . $registrationNum . '-' . $year;

                        return 'Detail Barang: '.$product;
                    })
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
                                TextEntry::make('status')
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
                                TextEntry::make('inventory.inventory_code')
                                    ->label('Kode Barang')
                                    ->color('primary')
                                    ->alignEnd()
                                    ->inlineLabel(),
                                TextEntry::make('inventory.name')
                                    ->label('Nama Inventory')
                                    ->color('primary')
                                    ->alignEnd()
                                    ->inlineLabel(),
                                TextEntry::make('inventory.unit.name')
                                    ->label('Satuan')
                                    ->color('primary')
                                    ->alignEnd()
                                    ->inlineLabel(),
                                TextEntry::make('inventory.category.name')
                                    ->label('Kategori')
                                    ->color('primary')
                                    ->alignEnd()
                                    ->inlineLabel(),
                                TextEntry::make('inventory.stock')
                                    ->label('Stok')
                                    ->color('primary')
                                    ->alignEnd()
                                    ->inlineLabel(),
                            ]),
                        Section::make('Barang')
                            ->columns(1)
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Nama Barang')
                                    ->color('primary')
                                    ->alignEnd()
                                    ->inlineLabel(),
                                TextEntry::make('registration_number')
                                    ->label('Nomor Registrasi')
                                    ->color('primary')
                                    ->alignEnd()
                                    ->formatStateUsing(function ($state, $record) {
                                        return sprintf('%05d', $state);
                                    })
                                    ->inlineLabel(),
                                TextEntry::make('brand')
                                    ->label('Brand - Tipe')
                                    ->color('primary')
                                    ->alignEnd()
                                    ->formatStateUsing(function ($state, $record) {
                                        $brand = $record->brand ?? '-';
                                        $type = $record->type ?? '-';
                                        return $brand . ' - ' . $type;
                                    })
                                    ->inlineLabel(),
                                TextEntry::make('size')
                                    ->label('Ukuran')
                                    ->color('primary')
                                    ->alignEnd()
                                    ->inlineLabel(),
                                TextEntry::make('material')
                                    ->label('Bahan')
                                    ->color('primary')
                                    ->alignEnd()
                                    ->inlineLabel(),
                            ]),
                        Section::make()
                            ->columns(1)
                            ->schema([
                                TextEntry::make('source.name')
                                    ->label('Sumber')
                                    ->color('primary')
                                    ->alignEnd()
                                    ->inlineLabel(),
                            ]),
                        Section::make()
                            ->columns(1)
                            ->schema([
                                TextEntry::make('price')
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
                                TextEntry::make('production_date')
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
                        TextEntry::make('nomor_pabrik')
                            ->label('Nomor Pabrikan')
                            ->color('primary')
                            ->alignEnd()
                            ->placeholder('-')
                            ->inlineLabel(),
                        TextEntry::make('nomor_rangka')
                            ->label('Nomor Rangka')
                            ->color('primary')
                            ->alignEnd()
                            ->placeholder('-')
                            ->inlineLabel(),
                        TextEntry::make('nomor_mesin')
                            ->label('Nomor Mesin')
                            ->color('primary')
                            ->alignEnd()
                            ->placeholder('-')
                            ->inlineLabel(),
                        TextEntry::make('nomor_polisi')
                            ->label('Nomor Polisi')
                            ->color('primary')
                            ->alignEnd()
                            ->placeholder('-')
                            ->inlineLabel(),
                        TextEntry::make('nomor_bpkb')
                            ->label('Nomor BPKB')
                            ->color('primary')
                            ->alignEnd()
                            ->placeholder('-')
                            ->inlineLabel(),
                    ]),
                Section::make('Keterangan')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('description')
                            ->label('Deskripsi')
                            ->html(),
                    ]),
            ]);
    }
}
