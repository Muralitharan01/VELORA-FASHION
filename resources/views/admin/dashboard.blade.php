@extends('layouts.admin')

@section('title', 'Enterprise Dashboard | Velora ERP')

@section('content')
<!-- Stats Counter Cards -->
<div class="row g-4 mb-4">
    <!-- Total Sales -->
    <div class="col-lg-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3.5 rounded-3 bg-white h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted fs-8 font-heading uppercase fw-semibold tracking-wider">Total Sales</span>
                    <h3 class="font-heading fw-bold mt-1 mb-0 text-dark">₹{{ number_format($stats['total_revenue'] ?? 0, 2) }}</h3>
                </div>
                <div class="bg-success-subtle text-success p-2.5 rounded-circle fs-4 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Total Orders -->
    <div class="col-lg-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3.5 rounded-3 bg-white h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted fs-8 font-heading uppercase fw-semibold tracking-wider">Total Orders</span>
                    <h3 class="font-heading fw-bold mt-1 mb-0 text-dark">{{ $stats['total_orders'] ?? 0 }}</h3>
                </div>
                <div class="bg-primary-subtle text-primary p-2.5 rounded-circle fs-4 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-cart3"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Customers -->
    <div class="col-lg-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3.5 rounded-3 bg-white h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted fs-8 font-heading uppercase fw-semibold tracking-wider">Total Customers</span>
                    <h3 class="font-heading fw-bold mt-1 mb-0 text-dark">{{ $stats['total_customers'] ?? 0 }}</h3>
                </div>
                <div class="bg-info-subtle text-info p-2.5 rounded-circle fs-4 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Returns -->
    <div class="col-lg-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3.5 rounded-3 bg-white h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted fs-8 font-heading uppercase fw-semibold tracking-wider">Pending Returns</span>
                    <h3 class="font-heading fw-bold mt-1 mb-0 text-danger">{{ $stats['pending_returns'] ?? 0 }}</h3>
                </div>
                <div class="bg-danger-subtle text-danger p-2.5 rounded-circle fs-4 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Secondary Stats Counters -->
<div class="row g-4 mb-4">
    <!-- Products In Catalog -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 rounded-3 bg-white d-flex flex-row align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-light p-2.5 rounded text-dark fs-5"><i class="bi bi-box-seam"></i></div>
                <div>
                    <span class="text-muted fs-8 font-heading uppercase d-block">Catalog Products</span>
                    <strong class="fs-6 text-dark font-heading">{{ $stats['total_products'] ?? 0 }} SKU</strong>
                </div>
            </div>
            <a href="{{ route('admin.products') }}" class="btn btn-outline-dark btn-sm rounded-pill fs-8 font-heading px-3">Manage</a>
        </div>
    </div>
    
    <!-- Pending Product Reviews -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 rounded-3 bg-white d-flex flex-row align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-light p-2.5 rounded text-dark fs-5"><i class="bi bi-star"></i></div>
                <div>
                    <span class="text-muted fs-8 font-heading uppercase d-block">Pending Reviews</span>
                    <strong class="fs-6 text-dark font-heading">{{ $stats['pending_reviews'] ?? 0 }} Approval</strong>
                </div>
            </div>
            <a href="{{ route('admin.reviews') }}" class="btn btn-outline-dark btn-sm rounded-pill fs-8 font-heading px-3">Review</a>
        </div>
    </div>

    <!-- Low Stock Alerts -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 rounded-3 bg-white d-flex flex-row align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-warning-subtle p-2.5 rounded text-warning fs-5"><i class="bi bi-exclamation-triangle"></i></div>
                <div>
                    <span class="text-muted fs-8 font-heading uppercase d-block">Low Stock Items</span>
                    <strong class="fs-6 text-danger font-heading">{{ $stats['low_stock_count'] ?? 0 }} Items</strong>
                </div>
            </div>
            <a href="{{ route('admin.products') }}" class="btn btn-outline-dark btn-sm rounded-pill fs-8 font-heading px-3">Replenish</a>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Orders Table -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="font-heading fw-bold mb-0">Recent Orders</h5>
                <a href="{{ route('admin.orders') }}" class="btn btn-outline-dark btn-sm rounded-pill font-heading fs-8 px-3">View All</a>
            </div>

            @if($recentOrders->count() == 0)
                <p class="text-muted fs-7">No orders logged in the database yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle fs-7">
                        <thead>
                            <tr class="bg-light">
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.orders.detail', $order->order_number) }}" class="text-decoration-none text-primary fw-bold">
                                            #{{ $order->order_number }}
                                        </a>
                                    </td>
                                    <td>{{ $order->user->name ?? 'Guest' }}</td>
                                    <td class="text-uppercase">{{ $order->payment_method }}</td>
                                    <td>
                                        <span class="badge bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }} fs-9 font-heading uppercase">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="fw-bold">₹{{ number_format($order->total, 2) }}</td>
                                    <td>{{ $order->created_at->format('d M, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Low Stock Alert Grid -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white h-100">
            <h5 class="font-heading fw-bold mb-4 text-danger"><i class="bi bi-exclamation-octagon me-2"></i>Low Stock Items</h5>
            
            @if($lowStockProducts->count() == 0)
                <div class="alert alert-success fs-7 py-3 m-0">
                    <i class="bi bi-check-circle-fill me-2"></i>All items are adequately stocked!
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach($lowStockProducts as $prod)
                        <div class="d-flex align-items-center justify-content-between border-bottom pb-2.5">
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $prod->thumbnail ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=50&q=80' }}" class="rounded shadow-sm" style="width: 40px; aspect-ratio: 3/4; object-fit: cover;" alt="">
                                <div>
                                    <h6 class="font-heading fw-bold mb-0 text-truncate" style="max-width: 140px;" title="{{ $prod->name }}">{{ $prod->name }}</h6>
                                    <span class="text-muted fs-8 font-heading">SKU: {{ $prod->sku }}</span>
                                </div>
                            </div>
                            <span class="badge bg-danger fs-8 font-heading">{{ $prod->stock }} left</span>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 text-center">
                    <a href="{{ route('admin.products') }}" class="btn btn-outline-danger btn-sm rounded-pill font-heading fs-8 px-4 w-100">Replenish Inventory</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
