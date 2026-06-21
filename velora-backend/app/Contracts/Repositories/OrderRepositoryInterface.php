<?php

namespace App\Contracts\Repositories;

use App\Models\Order;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface OrderRepositoryInterface
{
    public function findByOrderNumber(string $orderNumber): ?Order;
    public function getForUser(int $userId, int $perPage = 10): LengthAwarePaginator;
    public function create(array $data): Order;
    public function updateStatus(Order $order, string $status, string $comment = '', string $createdBy = 'system'): Order;
    public function getRecentOrders(int $limit = 10): Collection;
    public function getDashboardStats(): array;
    public function getSalesReport(string $startDate, string $endDate): array;
}