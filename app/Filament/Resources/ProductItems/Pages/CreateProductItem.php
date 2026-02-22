<?php

namespace App\Filament\Resources\ProductItems\Pages;

use App\Filament\Resources\ProductItems\ProductItemResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use App\Models\ProductIn;
use App\Models\Inventory;

class CreateProductItem extends CreateRecord
{
    protected static string $resource = ProductItemResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data){
            $productItem = static::getModel()::create([
                'inventory_id' => $data['inventory_id'],
                'name' => $data['name'],
                'registration_number' => $data['registration_number'],
                'brand' => $data['brand'],
                'type' => $data['type'],
                'size' => $data['size'],
                'material' => $data['material'],
                'production_date' => $data['production_date'],
                'nomor_pabrik' => $data['nomor_pabrik'] ?? null,
                'nomor_rangka' => $data['nomor_rangka'] ?? null,
                'nomor_mesin' => $data['nomor_mesin'] ?? null,
                'nomor_polisi' => $data['nomor_polisi'] ?? null,
                'nomor_bpkb' => $data['nomor_bpkb'] ?? null,
                'source_id' => $data['source_id'],
                'price' => $data['price'],
                'description' => $data['description'] ?? null,
                'status' => $data['status'],
            ]);

            ProductIn::create([
                'user_id' => auth()->id(),
                'product_item_id' => $productItem->id,
                'source_id' => $data['source_id'],
                'in_date' => $data['production_date'],
                'description' => $data['description'] ?? null,
            ]);

            $inventory = Inventory::where('id', $data['inventory_id'])
                ->lockForUpdate()
                ->first();

            if (! $inventory) {
                throw new \Exception('Inventory not found');
            }

            $inventory->stock = $inventory->stock + 1;
            $inventory->save();

            return $productItem;
        });
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
