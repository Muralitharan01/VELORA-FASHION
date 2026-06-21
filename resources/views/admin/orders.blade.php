@extends('layouts.admin')

@section('title', 'Order Management | Velora ERP')

@section('content')
<div class="row g-4" ng-controller="AdminOrderController" id="ordersListContainer">
    <div class="col-12">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white">
            <h5 class="font-heading fw-bold mb-4">Enterprise Order Registry</h5>
            
            <div class="table-responsive">
                <table class="table align-middle fs-7">
                    <thead>
                        <tr class="bg-light">
                            <th>Order #</th>
                            <th>Customer Name</th>
                            <th>Mobile Phone</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Total Amount</th>
                            <th>Shiprocket Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="order in orders">
                            <td>
                                <a href="/admin/orders/@{{ order.order_number || order.id }}" class="text-decoration-none text-primary fw-bold">
                                    #@{{ order.order_number }}
                                </a>
                                <span class="d-block text-muted fs-8">Date: @{{ order.created_at | date:'dd MMM yyyy' }}</span>
                            </td>
                            <td>@{{ order.user.name || 'Guest Customer' }}</td>
                            <td>@{{ order.user.phone || 'N/A' }}</td>
                            <td class="text-uppercase"><span class="badge bg-light text-dark">@{{ order.payment_method }}</span></td>
                            <td>
                                <span class="badge uppercase fs-9" ng-class="{'bg-success': order.status == 'delivered', 'bg-danger': order.status == 'cancelled', 'bg-warning': order.status == 'pending', 'bg-info': order.status == 'shipped' || order.status == 'confirmed'}">
                                    @{{ order.status }}
                                </span>
                            </td>
                            <td class="fw-bold text-dark">₹@{{ order.total }}</td>
                            <td>
                                <span class="badge bg-secondary" ng-show="!order.awb_code">Not Shipped</span>
                                <span class="badge bg-success" ng-show="order.awb_code">Synced (@{{ order.awb_code }})</span>
                            </td>
                            <td class="text-end">
                                <a href="/admin/orders/@{{ order.order_number || order.id }}" class="btn btn-outline-dark btn-sm rounded-pill font-heading fs-8 px-3">
                                    Manage Order
                                </a>
                            </td>
                        </tr>
                        <tr ng-show="orders.length === 0">
                            <td colspan="8" class="text-center text-muted py-4">No orders currently logged in ERP registry.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4" ng-show="pagination.last_page > 1">
                <nav aria-label="Orders Pagination">
                    <ul class="pagination pagination-sm m-0">
                        <li class="page-item" ng-class="{'disabled': pagination.current_page === 1}">
                            <button class="page-link" ng-click="fetchOrders(pagination.current_page - 1)">Previous</button>
                        </li>
                        <li class="page-item" ng-class="{'disabled': pagination.current_page === pagination.last_page}">
                            <button class="page-link" ng-click="fetchOrders(pagination.current_page + 1)">Next</button>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>
@endsection
