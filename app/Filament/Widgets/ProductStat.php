<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\ProductIn;
use App\Models\ProductItem;
use App\Models\ProductOut;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;
use Filament\Support\Colors\Color;

class ProductStat extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    protected function getStats(): array
    {
        //FILTER VARIABLE
        $startDate = filled($this->pageFilters['startDate'] ?? null)
            ? Carbon::parse($this->pageFilters['startDate'])
            : null;
        $endDate = filled($this->pageFilters['endDate'] ?? null)
            ? Carbon::parse($this->pageFilters['endDate'])
            : now();
        $productCategory = $this->pageFilters['productCategory'] ?? null;
        //FILTER VARIABLE


        $productQuery = ProductItem::query()
            ->when($startDate, fn ($q) => $q->where('production_date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->where('production_date', '<=', $endDate))
            ->when(filled($productCategory), fn ($q) => $q->whereRelation('inventory', 'category_id', $productCategory));
        // dd($productQuery->get());
        $totalProduct = $productQuery->count();
        $availableProduct = (clone $productQuery)->where('status', 'available')->count();
        $unavailableProduct = (clone $productQuery)->where('status', 'unavailable')->count();

        $productIds = (clone $productQuery)->pluck('id');

        $inventoryQuery = Inventory::query()
            ->when($startDate, fn ($q) => $q->where('updated_at', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->where('updated_at', '<=', $endDate))
            ->when(filled($productCategory), fn($q) => $q->where('category_id', $productCategory))
        ;
        $totalInventory = $inventoryQuery->count();
        $totalStock = $inventoryQuery->sum('stock');

        $categoryQuery = Category::query()
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->where('created_at', '<=', $endDate))

        ;
        $totalCategory = $categoryQuery->count();

        $ProductInQuery = ProductIn::query()
            ->when($startDate, fn ($q) => $q->where('in_date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->where('in_date', '<=', $endDate));
        $totalProductIn = $ProductInQuery->count();
        $allProductIn = ProductIn::query()->count();

        $ProductOutQuery = ProductOut::query()
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->where('created_at', '<=', $endDate));
        $totalProductOut = $ProductOutQuery->count();
        $allProductOut = ProductOut::query()->count();

        // Monthly sparkline data for the last 7 months
        $months = collect(range(6, 0))->map(fn (int $ago) => Carbon::now()->subMonths($ago)->startOfMonth());
        $monthlyProduct = ProductItem::query()
            ->where('created_at', '>=', $months->first())
            // ->when(filled($productCategory), fn ($q) => $q->whereIn('inventory.category.name', $productCategory))
            ->get();
        $monthlyProductIn = ProductIn::query()
            ->where('created_at', '>=', $months->first())
            ->get();
        $monthlyProductOut = ProductOut::query()
            ->where('created_at', '>=', $months->first())
            ->get();

        $productInChart = [];
        $productOutChart = [];

        foreach ($months as $month){
            $monthKey = $month->format('Y-m');

            $monthProductIns = $monthlyProductIn->filter(fn (ProductIn $pI): bool => $pI->created_at?->format('Y-m') === $monthKey);
            $monthProductInCount = $monthProductIns->count();

            $monthProductOuts = $monthlyProductOut->filter(fn (ProductOut $pO): bool => $pO->created_at?->format('Y-m') === $monthKey);
            $monthProductOutCount = $monthProductOuts->count();

            $productInChart[] = $monthProductInCount > 0
                ? $monthProductInCount
                : 0;

            $productOutChart[] = $monthProductOutCount > 0
                ? $monthProductOutCount
                : 0;
        }


        return [
            // Stat::make('Barang Masuk', $totalProductIn)
            //     ->color('success')
            //     ->description("Dari ". $allProductIn. " barang masuk")
            //     ->chart($productInChart),
            // Stat::make('Barang Keluar', $totalProductOut)
            //     ->color('danger')
            //     ->description("Dari ". $allProductOut. " barang keluar")
            //     ->chart($productOutChart),
            Stat::make('Barang Tersedia', $availableProduct)
                ->color(Color::Blue)
                ->description("Dari ". $totalProduct. " barang"),
            Stat::make('Jumlah Inventory', $totalInventory),
            Stat::make("Jumlah Category", $totalCategory)

        ];
    }
}
