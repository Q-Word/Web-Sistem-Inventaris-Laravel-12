<?php

namespace App\Filament\Widgets;

use App\Models\ProductIn;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Carbon\Carbon;

class ProductInChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Product In Chart';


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

        $productIns = ProductIn::query()
            ->where('created_at', '>=', $startDate)
            ->where('created_at', '<=', $endDate)
            ->when(filled($category), fn ($q) => $q->whereRelation('productItem.inventory', 'category_id', $category))
            ->get()
            ->groupBy(fn (ProductIn $productIn): string => $productIn->created_at?->format('Y-m') ?? '' )
            ->map(fn ($group) => $group->count())
        ;

        $labels = [];
        $data = [];

        foreach ($months as $month) {
            $labels[] = $month->format('M Y');
            $data[] = $productIns->get($month->format('Y-m'), 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'New Product',
                    'data' => $data,
                    'fill' => 'start',
                    'borderColor' => '#22c55e',
                    'backgroundColor' => 'rgba(34, 197, 94, 0.1)',
                ],
            ],
            'labels' => $labels,
        ];
    }
}
