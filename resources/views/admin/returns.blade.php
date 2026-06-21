@extends('layouts.admin')

@section('title', 'Return & Exchange Requests | Velora ERP')

@section('content')
<div class="row g-4" ng-controller="AdminReturnController">
    <div class="col-12">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white">
            <h5 class="font-heading fw-bold mb-4">Return & Exchange Requests Registry</h5>
            
            <div class="table-responsive">
                <table class="table align-middle fs-7">
                    <thead>
                        <tr class="bg-light">
                            <th>ID</th>
                            <th>Order ID</th>
                            <th>Customer Info</th>
                            <th>Type</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Date Requested</th>
                            <th class="text-end" style="width: 250px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="ret in returns">
                            <td><strong>#RET-@{{ ret.id }}</strong></td>
                            <td>
                                <a href="/admin/orders/@{{ ret.order.order_number }}" class="text-decoration-none text-primary fw-bold">
                                    #@{{ ret.order.order_number }}
                                </a>
                            </td>
                            <td>
                                <strong>@{{ ret.user.name }}</strong>
                                <span class="d-block text-muted fs-8">Phone: @{{ ret.user.phone }}</span>
                            </td>
                            <td><span class="badge bg-dark uppercase fs-9">@{{ ret.type }}</span></td>
                            <td><p class="text-muted fs-8 mb-0" title="@{{ ret.reason }}">@{{ ret.reason }}</p></td>
                            <td>
                                <span class="badge uppercase fs-9" ng-class="{'bg-success': ret.status == 'approved' || ret.status == 'completed', 'bg-danger': ret.status == 'rejected', 'bg-warning': ret.status == 'pending'}">
                                    @{{ ret.status }}
                                </span>
                            </td>
                            <td>@{{ ret.created_at | date:'dd MMM yyyy' }}</td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2" ng-show="ret.status == 'pending'">
                                    <button class="btn btn-success btn-sm rounded-pill font-heading fs-8 px-3" ng-click="updateStatus(ret.id, 'approved')">
                                        Approve
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm rounded-pill font-heading fs-8 px-3" ng-click="updateStatus(ret.id, 'rejected')">
                                        Reject
                                    </button>
                                </div>
                                <span class="text-muted fs-8" ng-show="ret.status != 'pending'">Handled</span>
                            </td>
                        </tr>
                        <tr ng-show="returns.length === 0">
                            <td colspan="8" class="text-center text-muted py-4">No return or exchange requests logged in DB.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
