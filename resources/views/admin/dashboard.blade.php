@extends('layouts.admin')

@section('title', 'Enterprise Dashboard | Velora ERP')

@section('content')
<!-- Welcome Header -->
<div class="row mb-5 align-items-center">
    <div class="col-md-8">
        <span class="text-gold font-heading uppercase fs-8 tracking-widest fw-semibold mb-1 d-inline-block" style="color: var(--color-gold) !important;">System Overview</span>
        <h1 class="font-heading fw-bold mb-1 text-dark uppercase tracking-wider fs-3" style="color: var(--color-primary) !important; font-weight: 800 !important;">Enterprise Dashboard</h1>
        <p class="text-muted mb-0 fs-7" style="color: var(--color-text-muted) !important;">Real-time inventory levels, premium order tracking, and sales analytics.</p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <span class="fs-9 uppercase tracking-widest text-white border px-3 py-2 rounded-1 fw-bold" style="background-color: var(--color-primary) !important; border-color: var(--color-primary) !important;">
            Live ERP Session
        </span>
    </div>
</div>

<!-- Stats Counter Cards -->
<div class="row g-4 mb-5">
    <!-- Total Sales -->
    <div class="col-lg-3 col-sm-6">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white h-100" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted fs-8 font-heading uppercase fw-semibold tracking-wider" style="color: var(--color-text-muted) !important;">Total Sales</span>
                    <h3 class="font-heading fw-bold mt-2 mb-0 text-dark fs-4" style="color: var(--color-primary) !important;">₹{{ number_format($stats['total_sales'] ?? 0, 2) }}</h3>
                </div>
                <div class="bg-gold-light text-gold p-3 rounded-circle fs-5 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: var(--color-gold-light) !important; color: var(--color-gold) !important;">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>
            <div class="mt-3 fs-9 text-muted uppercase tracking-wider">
                Today: <strong class="text-dark">₹{{ number_format($stats['today_revenue'] ?? 0, 2) }}</strong>
            </div>
        </div>
    </div>
    
    <!-- Total Orders -->
    <div class="col-lg-3 col-sm-6">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white h-100" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted fs-8 font-heading uppercase fw-semibold tracking-wider" style="color: var(--color-text-muted) !important;">Total Orders</span>
                    <h3 class="font-heading fw-bold mt-2 mb-0 text-dark fs-4" style="color: var(--color-primary) !important;">{{ $stats['total_orders'] ?? 0 }}</h3>
                </div>
                <div class="bg-gold-light text-gold p-3 rounded-circle fs-5 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: var(--color-gold-light) !important; color: var(--color-gold) !important;">
                    <i class="bi bi-cart3"></i>
                </div>
            </div>
            <div class="mt-3 fs-9 text-muted uppercase tracking-wider">
                Today: <strong class="text-dark">{{ $stats['today_orders'] ?? 0 }} Orders</strong>
            </div>
        </div>
    </div>

    <!-- Active Customers -->
    <div class="col-lg-3 col-sm-6">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white h-100" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted fs-8 font-heading uppercase fw-semibold tracking-wider" style="color: var(--color-text-muted) !important;">Total Customers</span>
                    <h3 class="font-heading fw-bold mt-2 mb-0 text-dark fs-4" style="color: var(--color-primary) !important;">{{ $stats['total_customers'] ?? 0 }}</h3>
                </div>
                <div class="bg-gold-light text-gold p-3 rounded-circle fs-5 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: var(--color-gold-light) !important; color: var(--color-gold) !important;">
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <div class="mt-3 fs-9 text-muted uppercase tracking-wider">
                Active Buyers in DB
            </div>
        </div>
    </div>

    <!-- Pending Returns -->
    <div class="col-lg-3 col-sm-6">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white h-100" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted fs-8 font-heading uppercase fw-semibold tracking-wider" style="color: var(--color-text-muted) !important;">Pending Returns</span>
                    <h3 class="font-heading fw-bold mt-2 mb-0 text-danger fs-4">{{ $stats['pending_returns'] ?? 0 }}</h3>
                </div>
                <div class="p-3 rounded-circle fs-5 d-flex align-items-center justify-content-center text-danger" style="width: 50px; height: 50px; background-color: rgba(220, 53, 69, 0.1) !important;">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </div>
            </div>
            <div class="mt-3 fs-9 text-muted uppercase tracking-wider">
                Needs Immediate Action
            </div>
        </div>
    </div>
</div>

<!-- Secondary Quick Action Stats -->
<div class="row g-4 mb-5">
    <!-- Products In Catalog -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 rounded-3 bg-white d-flex flex-row align-items-center justify-content-between" style="border: 1px solid var(--color-border-light) !important; border-radius: 12px !important;">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-light p-2.5 rounded text-dark fs-5"><i class="bi bi-box-seam text-gold"></i></div>
                <div>
                    <span class="text-muted fs-8 font-heading uppercase d-block">Catalog Products</span>
                    <strong class="fs-7 text-dark font-heading">{{ $stats['total_products'] ?? 0 }} SKU</strong>
                </div>
            </div>
            <a href="{{ route('admin.products') }}" class="btn btn-gold rounded-pill fs-8 font-heading px-3 py-1.5" style="background-color: var(--color-gold) !important; border-color: var(--color-gold) !important; color: #fff !important;">Manage</a>
        </div>
    </div>
    
    <!-- Pending Product Reviews -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 rounded-3 bg-white d-flex flex-row align-items-center justify-content-between" style="border: 1px solid var(--color-border-light) !important; border-radius: 12px !important;">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-light p-2.5 rounded text-dark fs-5"><i class="bi bi-star text-gold"></i></div>
                <div>
                    <span class="text-muted fs-8 font-heading uppercase d-block">Pending Reviews</span>
                    <strong class="fs-7 text-dark font-heading">{{ $stats['pending_reviews'] ?? 0 }} Approval</strong>
                </div>
            </div>
            <a href="{{ route('admin.reviews') }}" class="btn btn-gold rounded-pill fs-8 font-heading px-3 py-1.5" style="background-color: var(--color-gold) !important; border-color: var(--color-gold) !important; color: #fff !important;">Review</a>
        </div>
    </div>

    <!-- Low Stock Alerts -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 rounded-3 bg-white d-flex flex-row align-items-center justify-content-between" style="border: 1px solid var(--color-border-light) !important; border-radius: 12px !important;">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-warning-subtle p-2.5 rounded text-warning fs-5"><i class="bi bi-exclamation-triangle"></i></div>
                <div>
                    <span class="text-muted fs-8 font-heading uppercase d-block">Low Stock Items</span>
                    <strong class="fs-7 text-danger font-heading">{{ $stats['low_stock_count'] ?? 0 }} Items</strong>
                </div>
            </div>
            <a href="{{ route('admin.products') }}" class="btn btn-outline-danger btn-sm rounded-pill fs-8 font-heading px-3 py-1.5" style="border-radius: 50px !important;">Replenish</a>
        </div>
    </div>
</div>

<!-- Dynamic Charts & Analytics Visualization -->
<div class="row g-4 mb-5">
    <!-- Sales Area Chart -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white h-100" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="font-heading fw-bold mb-1 text-dark uppercase tracking-wider fs-6" style="color: var(--color-primary) !important;">Revenue & Sales Trends</h5>
                    <p class="text-muted fs-8 mb-0" style="color: var(--color-text-muted) !important;">Daily performance statistics collected over the last 30 days.</p>
                </div>
            </div>
            <div style="height: 320px; position: relative;">
                <canvas id="salesTrendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Order Distribution Doughnut Chart -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white h-100" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
            <div class="mb-4">
                <h5 class="font-heading fw-bold mb-1 text-dark uppercase tracking-wider fs-6" style="color: var(--color-primary) !important;">Order Status Share</h5>
                <p class="text-muted fs-8 mb-0" style="color: var(--color-text-muted) !important;">Proportion of orders by shipment state.</p>
            </div>
            <div style="height: 250px; position: relative;" class="d-flex justify-content-center align-items-center">
                <canvas id="orderStatusChart"></canvas>
            </div>
            <div class="d-flex justify-content-around mt-4 pt-2 border-top fs-8 font-heading uppercase text-center text-muted" style="border-color: var(--color-border-light) !important;">
                <div>
                    <span class="d-block fw-bold text-success">{{ $stats['delivered_orders'] ?? 0 }}</span>
                    <span>Delivered</span>
                </div>
                <div>
                    <span class="d-block fw-bold text-gold" style="color: var(--color-gold) !important;">{{ $stats['pending_orders'] ?? 0 }}</span>
                    <span>Pending</span>
                </div>
                <div>
                    <span class="d-block fw-bold text-danger">{{ $stats['cancelled_orders'] ?? 0 }}</span>
                    <span>Cancelled</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tables & Grid -->
<div class="row g-4">
    <!-- Recent Orders Table -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white h-100" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="font-heading fw-bold mb-0 uppercase tracking-wider fs-6" style="color: var(--color-primary) !important;">Recent Orders</h5>
                <a href="{{ route('admin.orders') }}" class="btn btn-gold rounded-pill font-heading fs-8 px-4 py-2">View All</a>
            </div>

            @if($recentOrders->count() == 0)
                <div class="text-center py-4">
                    <p class="text-muted fs-7 mb-0">No orders logged in the database yet.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle fs-7 text-dark mb-0">
                        <thead>
                            <tr class="bg-light font-heading uppercase fs-8 tracking-wider">
                                <th class="py-3 px-3">Order #</th>
                                <th class="py-3">Customer</th>
                                <th class="py-3">Method</th>
                                <th class="py-3">Status</th>
                                <th class="py-3">Total</th>
                                <th class="py-3 text-end px-3">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                                <tr style="border-bottom: 1px solid var(--color-border-light);">
                                    <td class="py-3 px-3">
                                        <a href="{{ route('admin.orders.detail', $order->order_number) }}" class="text-decoration-none text-gold fw-bold">
                                            #{{ $order->order_number }}
                                        </a>
                                    </td>
                                    <td class="py-3 fw-semibold">{{ $order->user->name ?? 'Guest' }}</td>
                                    <td class="py-3 text-uppercase"><span class="badge border bg-white text-muted fs-9 px-2 py-1" style="border-color: var(--color-border-light) !important;">{{ $order->payment_method }}</span></td>
                                    <td class="py-3">
                                        @if($order->status === 'delivered')
                                            <span class="badge bg-success text-white px-3 py-1.5 rounded-pill font-heading uppercase fs-9 fw-semibold">{{ $order->status }}</span>
                                        @elseif($order->status === 'cancelled')
                                            <span class="badge bg-danger text-white px-3 py-1.5 rounded-pill font-heading uppercase fs-9 fw-semibold">{{ $order->status }}</span>
                                        @else
                                            <span class="badge text-dark px-3 py-1.5 rounded-pill font-heading uppercase fs-9 fw-semibold" style="background-color: var(--color-gold-light) !important; color: var(--color-gold) !important;">{{ $order->status }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3 fw-bold" style="color: var(--color-primary) !important;">₹{{ number_format($order->total, 2) }}</td>
                                    <td class="py-3 text-end px-3 text-muted fs-8">{{ $order->created_at->format('d M, Y') }}</td>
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
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white h-100" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
            <h5 class="font-heading fw-bold mb-4 text-danger uppercase tracking-wider fs-6"><i class="bi bi-exclamation-octagon me-2"></i>Low Stock Alert</h5>
            
            @if($lowStockProducts->count() == 0)
                <div class="alert alert-success fs-7 py-3 m-0 rounded-2 border-0 bg-success-subtle text-success">
                    <i class="bi bi-check-circle-fill me-2"></i>All items are adequately stocked!
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach($lowStockProducts as $prod)
                        <div class="d-flex align-items-center justify-content-between border-bottom pb-2.5" style="border-color: var(--color-border-light) !important;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-white rounded p-1 border shadow-xs d-flex align-items-center justify-content-center" style="width: 40px; height: 50px; border-color: var(--color-border-light) !important;">
                                    <img src="{{ $prod->thumbnail ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=50&q=80' }}" class="rounded" style="max-width: 100%; max-height: 100%; object-fit: cover;" alt="">
                                </div>
                                <div>
                                    <h6 class="font-heading fw-bold mb-0 text-truncate text-dark fs-7" style="max-width: 140px;" title="{{ $prod->name }}">{{ $prod->name }}</h6>
                                    <span class="text-muted fs-8 font-heading">SKU: {{ $prod->sku }}</span>
                                </div>
                            </div>
                            <span class="badge bg-danger fs-8 font-heading px-2 py-1.5">{{ $prod->stock }} left</span>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.products') }}" class="btn btn-outline-danger btn-sm rounded-pill font-heading fs-8 px-4 w-100 py-2" style="border-radius: 50px !important;">Replenish Inventory</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Fetch Chart Data from API
    $.ajax({
        url: '/api/admin/dashboard',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Authorization': 'Bearer ' + localStorage.getItem('admin_token')
        },
        success: function(data) {
            initSalesTrendChart(data.sales_data || []);
            initOrderStatusChart(data.stats);
        },
        error: function() {
            // Fallback empty setups
            initSalesTrendChart([]);
            initOrderStatusChart({
                delivered_orders: {{ $stats['delivered_orders'] ?? 0 }},
                pending_orders: {{ $stats['pending_orders'] ?? 0 }},
                cancelled_orders: {{ $stats['cancelled_orders'] ?? 0 }}
            });
        }
    });

    function initOrderStatusChart(stats) {
        const ctx = document.getElementById('orderStatusChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Delivered', 'Pending', 'Cancelled'],
                datasets: [{
                    data: [
                        stats.delivered_orders || 0,
                        stats.pending_orders || 0,
                        stats.cancelled_orders || 0
                    ],
                    backgroundColor: [
                        '#86efac', // Success light green
                        '#C29F4C', // Luxury Gold
                        '#5C0612'  // Deep Burgundy
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                cutout: '75%'
            }
        });
    }

    function initSalesTrendChart(salesData) {
        const ctx = document.getElementById('salesTrendChart').getContext('2d');
        
        // Formulate labels and points
        let labels = [];
        let points = [];
        
        if (salesData.length > 0) {
            salesData.forEach(function(item) {
                const date = new Date(item.date);
                labels.push(date.toLocaleDateString('en-US', { day: 'numeric', month: 'short' }));
                points.push(parseFloat(item.revenue));
            });
        } else {
            // Mock entries if database is empty for display
            labels = ['1 Jun', '5 Jun', '10 Jun', '15 Jun', '20 Jun', '21 Jun'];
            points = [12000, 19000, 15000, 25000, 22000, 30000];
        }

        // Gradient Fill Setup (Deep Burgundy Fill)
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(92, 6, 18, 0.35)');
        gradient.addColorStop(1, 'rgba(252, 248, 242, 0.01)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Revenue',
                    data: points,
                    borderColor: '#5C0612',
                    borderWidth: 2,
                    pointBackgroundColor: '#C29F4C',
                    pointBorderColor: '#5C0612',
                    pointHoverRadius: 6,
                    pointRadius: 4,
                    fill: true,
                    backgroundColor: gradient,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        grid: {
                            color: '#EFE5D9'
                        },
                        ticks: {
                            color: '#826F70',
                            font: {
                                family: 'Inter',
                                size: 10
                            },
                            callback: function(value) {
                                return '₹' + value;
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#826F70',
                            font: {
                                family: 'Inter',
                                size: 10
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
@endsection
