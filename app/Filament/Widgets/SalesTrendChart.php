<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Order;
use Illuminate\Support\Carbon;

class SalesTrendChart extends ChartWidget
{
    public function getHeading(): ?string
    {
        return 'Sales Trend';
    }

    protected function getFilters(): ?array
    {
        return [
            'daily' => 'Daily (7 days)',
            'weekly' => 'Weekly (8 weeks)',
            'monthly' => 'Monthly (12 months)',
            'yearly' => 'Yearly (5 years)',
        ];
    }

    protected function getData(): array
    {
        $filter = $this->filter ?? 'daily';

        return match ($filter) {
            'weekly' => $this->weeklyData(),
            'monthly' => $this->monthlyData(),
            'yearly' => $this->yearlyData(),
            default => $this->dailyData(),
        };
    }

    protected function dailyData(): array
    {
        $labels = collect(range(6, 0))->map(
            fn($i) =>
            Carbon::today()->subDays($i)->format('d M')
        );

        $data = collect(range(6, 0))->map(
            fn($i) =>
            Order::whereDate('created_at', Carbon::today()->subDays($i))
                ->sum('grand_total')
        );

        return $this->chart($labels, $data);
    }

    protected function weeklyData(): array
    {
        $labels = collect(range(7, 0))->map(
            fn($i) =>
            'Week ' . Carbon::now()->subWeeks($i)->weekOfYear
        );

        $data = collect(range(7, 0))->map(
            fn($i) =>
            Order::whereBetween(
                'created_at',
                [
                    Carbon::now()->subWeeks($i)->startOfWeek(),
                    Carbon::now()->subWeeks($i)->endOfWeek(),
                ]
            )->sum('grand_total')
        );

        return $this->chart($labels, $data);
    }

    protected function monthlyData(): array
    {
        $labels = collect(range(11, 0))->map(
            fn($i) =>
            Carbon::now()->subMonths($i)->format('M Y')
        );

        $data = collect(range(11, 0))->map(
            fn($i) =>
            Order::whereYear('created_at', Carbon::now()->subMonths($i)->year)
                ->whereMonth('created_at', Carbon::now()->subMonths($i)->month)
                ->sum('grand_total')
        );

        return $this->chart($labels, $data);
    }

    protected function yearlyData(): array
    {
        $labels = collect(range(4, 0))->map(
            fn($i) =>
            Carbon::now()->subYears($i)->format('Y')
        );

        $data = collect(range(4, 0))->map(
            fn($i) =>
            Order::whereYear('created_at', Carbon::now()->subYears($i)->year)
                ->sum('grand_total')
        );

        return $this->chart($labels, $data);
    }

    protected function chart($labels, $data): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Sales',
                    'data' => $data,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
