<?php

namespace App\Filament\Widgets;

use App\Models\ProductIn;
use App\Models\ProductOut;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Carbon\Carbon;

class ProductOutChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Product Out Chart';


    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $startDate = filled($this->pageFilters['startDate'] ?? null)
            ? Carbon::parse($this->pageFilters['startDate'])->startOfMonth()
            : Carbon::now()->subMonths(11)->startOfMonth();
        $endDate = filled($this->pageFilters['endDate'] ?? null)
            ? Carbon::parse($this->pageFilters['endDate'])->endOfMonth()
            : now();
        $category = $this->pageFilters['productCategory'] ?? null;

        $months = collect();
        $cursor = $startDate->copy();

        while ($cursor->lte($endDate)) {
            $months->push($cursor->copy());
            $cursor->addMonth();
        }

        $productOuts = ProductOut::query()
            ->where('out_date', '>=', $startDate)
            ->where('out_date', '<=', $endDate)
            ->when(filled($category), fn($q) => $q->whereRelation('productItem.inventory', 'category_id', $category))
            ->get()
            ->groupBy(fn (ProductOut $productOut): string => $productOut->out_date?->format('Y-m') ?? '' )
            ->map(fn ($group) => $group->count())
        ;

        $labels = [];
        $data = [];

        foreach ($months as $month) {
            $labels[] = $month->format('M Y');
            $data[] = $productOuts->get($month->format('Y-m'), 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Product Out',
                    'data' => $data,
                    'fill' => 'start',
                    'borderColor' => '#c53d22',
                    'backgroundColor' => 'rgba(197, 91, 34, 0.1)',
                ],
            ],
            'labels' => $labels,
        ];
    }
}
