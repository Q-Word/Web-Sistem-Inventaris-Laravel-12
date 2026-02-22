<?php

namespace App\Filament\Resources\ProductIns\Tables;

use Carbon\Carbon;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductInsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->tooltip(fn($record) => "Diinput oleh: " . $record->user->name)
                    ->sortable(),
                TextColumn::make('product_item_id')
                    ->label('Barang')
                    ->formatStateUsing(function ($record) {
                        $code = $record->productItem->inventory->inventory_code;
                        $registrationNum = sprintf('%05d', $record->productItem->registration_number);
                        // $year = $record->productItem->registation_number;
                        $year = Carbon::parse($record->productItem->production_date)->year;
                        $product = $code . '-' . $registrationNum . '-' . $year;

                        return $product;
                    })
                    ->sortable()
                    ->tooltip("Kode Barang - Nomor Registrasi - Tahun Pengadaan"),
                TextColumn::make('source.name')
                    ->label('Sumber Barang')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('in_date')
                    ->label('Tanggal Pengadaan')
                    ->date($format = 'd M Y')
                    ->sortable(),
                TextColumn::make('description')
                    ->label('Deskripsi')
                    ->html()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordUrl(null)
            ->recordAction(ViewAction::class)
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),

                ])
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
