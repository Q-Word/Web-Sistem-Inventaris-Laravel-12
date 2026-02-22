<?php

namespace App\Filament\Resources\ProductOuts\Pages;

use App\Filament\Resources\ProductOuts\ProductOutResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProductOuts extends ListRecords
{
    protected static string $resource = ProductOutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
