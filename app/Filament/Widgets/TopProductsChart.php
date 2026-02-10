<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class TopProductsChart extends ChartWidget
{
    public function getHeading(): ?string
    {
        return 'Top Products';
    }

    protected function getData(): array
    {
        $topProducts = OrderItem::query()
            ->select(
                'sku',
                DB::raw('SUM(quantity) as total_qty')
            )
            ->groupBy('sku')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Units Sold',
                    'data' => $topProducts->pluck('total_qty'),
                ],
            ],
            'labels' => $topProducts->pluck('sku'),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
