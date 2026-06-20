<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrdersChart extends ChartWidget
{
    protected static ?string $heading = 'Orders (Last 7 Days)';

    public static function canView(): bool
    {
        return auth()->user()->can('view-orders');
    }

    protected function getData(): array
    {
        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i));

        $data = $days->map(function ($day) {
            return Order::whereDate('created_at', $day)->count();
        });

        return [
            'datasets' => [
                [
                    'label'           => 'Orders',
                    'data'            => $data->toArray(),
                    'borderColor'     => '#6366f1',
                    'backgroundColor' => 'rgba(99, 102, 241, 0.1)',
                    'fill'            => true,
                ],
            ],
            'labels' => $days->map(fn ($day) => $day->format('M d'))->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
