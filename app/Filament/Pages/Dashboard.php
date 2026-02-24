<?php

namespace App\Filament\Pages;

// use App\Filament\Widgets\LogProductStat;

use App\Filament\Widgets\ProductInChart;
use App\Filament\Widgets\ProductOutChart;
use App\Filament\Widgets\ProductStat;
use App\Models\Category;
use App\Models\Inventory;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\AccountWidget;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    protected static string $routePath = 'my-dashboard';

    protected static ?string $title = 'My Dashboard';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?int $navigationSort = 1;
    // protected string $view = 'filament.pages.dashboard';

    public function filtersForm(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        DatePicker::make('startDate')
                            ->maxDate(fn (Get $get) => $get('endDate') ?: now()),
                        DatePicker::make('endDate')
                            ->minDate(fn (Get $get) => $get('startDate') ?: now())
                            ->maxDate(now()),
                        Select::make('productCategory')
                            ->searchable()
                            ->options(fn () => Category::pluck('name', 'id')->unique()->all())
                    ])
            ])
        ;
    }

    public function getWidgets(): array
    {
        return [
            // AccountWidget::make(),
            ProductStat::class,
            ProductInChart::class,
            ProductOutChart::class,
            // LogProductStat::class,
        ];
    }
}
