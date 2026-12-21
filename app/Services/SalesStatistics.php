<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Números de ventas para el dashboard del admin.
 */
class SalesStatistics
{
    /**
     * Total cobrado, en pesos.
     */
    public function totalRevenue(): float
    {
        return Order::paid()->sum('total') / 100;
    }

    /**
     * Cantidad de compras en un estado.
     */
    public function ordersWithStatus(string $status): int
    {
        return Order::where('status', $status)->count();
    }

    /**
     * Cantidad de compras cobradas.
     */
    public function paidOrders(): int
    {
        return Order::paid()->count();
    }

    /**
     * Libros con más unidades vendidas. Cada resultado trae
     * la relación book y el atributo units_sold.
     *
     * @return Collection<int, OrderItem>
     */
    public function bestSellingBooks(int $limit = 5): Collection
    {
        return OrderItem::query()
            ->select('book_id')
            ->selectRaw('SUM(quantity) as units_sold')
            ->whereHas('order', fn (Builder $query) => $query->paid())
            ->groupBy('book_id')
            ->orderByDesc('units_sold')
            ->with('book')
            ->take($limit)
            ->get();
    }

    /**
     * Facturación de cada mes (clave "Y-m"), del más viejo al más nuevo.
     *
     * @return Collection<string, float>
     */
    public function revenueByMonth(): Collection
    {
        return Order::paid()
            ->whereNotNull('paid_at')
            ->get()
            ->groupBy(fn (Order $order) => $order->paid_at->format('Y-m'))
            ->map(fn (Collection $orders) => $orders->sum('total'))
            ->sortKeys();
    }

    /**
     * Mes con mayor facturación, o null si no hay ventas.
     *
     * @return array{month: Carbon, revenue: float}|null
     */
    public function bestMonth(): ?array
    {
        $months = $this->revenueByMonth();

        if ($months->isEmpty()) {
            return null;
        }

        $key = $months->sort()->keys()->last();

        return [
            'month' => Carbon::parse($key . '-01'),
            'revenue' => $months[$key],
        ];
    }
}
