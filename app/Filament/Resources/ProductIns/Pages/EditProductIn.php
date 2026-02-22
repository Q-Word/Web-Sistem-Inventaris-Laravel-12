<?php

namespace App\Filament\Resources\ProductIns\Pages;

use App\Filament\Resources\ProductIns\ProductInResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProductIn extends EditRecord
{
    protected static string $resource = ProductInResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
