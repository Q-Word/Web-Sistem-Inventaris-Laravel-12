<?php

namespace App\Filament\Pages;

// use App\Filament\Widgets\LogProductStat;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\AccountWidget;


class Dashboard extends BaseDashboard
{
    protected static string $routePath = 'my-dashboard';

    protected static ?string $title = 'My Dashboard';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?int $navigationSort = 1;
    // protected string $view = 'filament.pages.dashboard';

    public function getWidgets(): array
    {
        return [
            AccountWidget::make(),
            // LogProductStat::class,
        ];
    }
}
