<?php

namespace App\Filament\Resources\ProductItems\Pages;

use App\Filament\Resources\ProductItems\ProductItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;

class ListProductItems extends ListRecords
{
    protected static string $resource = ProductItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'available' => Tab::make()->query(fn ($query) => $query->where('status', 'available')
            ),
            'unavailable' => Tab::make()->query(fn ($query) => $query->where('status', 'unavailable')
            ),
            'null' => Tab::make('All'),
        ];
    }
}
