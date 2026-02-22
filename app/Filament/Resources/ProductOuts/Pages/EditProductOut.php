<?php

namespace App\Filament\Resources\ProductOuts\Pages;

use App\Filament\Resources\ProductOuts\ProductOutResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProductOut extends EditRecord
{
    protected static string $resource = ProductOutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
