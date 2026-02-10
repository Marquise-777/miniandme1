<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Order;
use App\Models\ItemVariantCombination;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SalesStats extends StatsOverviewWidget
{
    // public static function canView(): bool
    // {
    //     return Auth::check() && Auth::user()->role === 'admin';
    // }
    protected function getStats(): array
    {
        return [
            Stat::make('Total Sales', '₹ ' . number_format(
                Order::sum('grand_total'),
                2
            ))
                ->icon('heroicon-o-banknotes')
                ->chart(
                    collect(range(6, 0))->map(function ($i) {
                        return Order::whereDate(
                            'created_at',
                            Carbon::today()->subDays($i)
                        )->sum('grand_total');
                    })->toArray()
                )
                ->color('success'),

            Stat::make('Total Due', '₹ ' . number_format(
                Order::sum('due'),
                2
            ))
                ->icon('heroicon-o-clock')
                ->chart(
                    collect(range(6, 0))->map(
                        fn($i) =>
                        Order::whereDate(
                            'created_at',
                            now()->subDays($i)
                        )->sum('due')
                    )->toArray()
                )
                ->color('warning'),


            Stat::make(
                'Low Stock Items',
                ItemVariantCombination::where('stock', '<=', 5)->count()
            )
                ->icon('heroicon-o-exclamation-triangle')
                ->chart(
                    collect(range(6, 0))->map(
                        fn($i) =>
                        ItemVariantCombination::where('stock', '<=', 5)
                            ->whereDate('updated_at', now()->subDays($i))
                            ->count()
                    )->toArray()
                )
                ->color('danger'),

            Stat::make('Total Orders', Order::count())
                ->icon('heroicon-o-receipt-percent')
                ->chart(
                    collect(range(6, 0))->map(
                        fn($i) =>
                        Order::whereDate(
                            'created_at',
                            now()->subDays($i)
                        )->count()
                    )->toArray()
                )
                ->color('info'),

        ];
    }
}
