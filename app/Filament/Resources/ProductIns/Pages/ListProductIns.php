<?php

namespace App\Filament\Resources\ProductIns\Pages;

use App\Filament\Resources\ProductIns\ProductInResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProductIns extends ListRecords
{
    protected static string $resource = ProductInResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
