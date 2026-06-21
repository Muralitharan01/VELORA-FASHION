<?php

namespace App\Repositories;

use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Models\Order;
use App\Models\OrderTimeline;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    public function __construct(Order $model)
    {
        parent::__construct($model);
    }

    public function findByOrderNumber(string $orderNumber): ?Order
    {
        return Order::with(['items', 'timelines', 'payment', 'user'])
            ->where('order_number', $orderNumber)
            ->first();
    }

    public function getForUser(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return Order::with(['items', 'timelines'])
            ->where('user_id', $userId)
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function updateStatus(Order $order, string $status, string $comment = '', string $createdBy = 'system'): Order
    {
        $order->update(['status' => $status]);

        OrderTimeline::create([
            'order_id' => $order->id,
            'status' => $status,
            'comment' => $comment,
            'created_by' => $createdBy,
        ]);

        return $order->fresh();
    }

    public function getRecentOrders(int $limit = 10): Collection
    {
        return Order::with(['user', 'items'])->latest()->limit($limit)->get();
    }

    public function getDashboardStats(): array
    {
        $today = now()->toDateString();
        $thisMonth = now()->format('Y-m');

        return [
            'total_orders' => Order::count(),
            'today_orders' => Order::whereDate('created_at', $today)->count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'delivered_orders' => Order::where('status', 'delivered')->count(),
            'cancelled_orders' => Order::where('status', 'cancelled')->count(),
            'today_revenue' => Order::whereDate('created_at', $today)->where('payment_status', 'paid')->sum('total'),
            'monthly_revenue' => Order::where(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"), $thisMonth)->where('payment_status', 'paid')->sum('total'),
            'total_sales' => Order::where('payment_status', 'paid')->sum('total'),
        ];
    }

    public function getSalesReport(string $startDate, string $endDate): array
    {
        return Order::selectRaw('DATE(created_at) as date, COUNT(*) as orders, SUM(total) as revenue')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'paid')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->toArray();
    }
}