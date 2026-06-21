@extends('layouts.admin')

@section('title', 'Reports & Analytics | Velora ERP')

@section('content')
<div class="row g-4" ng-controller="AdminReportController">
    <!-- Sales Report -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white h-100">
            <h5 class="font-heading fw-bold mb-4"><i class="bi bi-graph-up text-success me-2"></i>Sales Report (Last 30 Days)</h5>
            <div class="table-responsive">
                <table class="table align-middle fs-7">
                    <thead>
                        <tr class="bg-light">
                            <th>Date</th>
                            <th class="text-center">Orders Count</th>
                            <th class="text-end">Revenue Collected</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="sale in salesReport">
                            <td><strong>@{{ sale.date | date:'dd MMM yyyy' }}</strong></td>
                            <td class="text-center">@{{ sale.orders_count }} orders</td>
                            <td class="text-end fw-bold text-success">₹@{{ sale.revenue }}</td>
                        </tr>
                        <tr ng-show="salesReport.length === 0">
                            <td colspan="3" class="text-center text-muted py-4">No sales data recorded in period.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Inventory Report -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white h-100">
            <h5 class="font-heading fw-bold mb-4"><i class="bi bi-box-seam text-primary me-2"></i>Inventory Report (Current Stock)</h5>
            <div class="table-responsive">
                <table class="table align-middle fs-7">
                    <thead>
                        <tr class="bg-light">
                            <th>SKU</th>
                            <th>Product Name</th>
                            <th class="text-center">Stock Level</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="item in inventoryReport">
                            <td><code>@{{ item.sku }}</code></td>
                            <td><strong>@{{ item.name }}</strong></td>
                            <td class="text-center">
                                <span class="badge" ng-class="{'bg-success': item.stock > 10, 'bg-danger': item.stock <= 10}">@{{ item.stock }} left</span>
                            </td>
                        </tr>
                        <tr ng-show="inventoryReport.length === 0">
                            <td colspan="3" class="text-center text-muted py-4">No inventory matching.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
