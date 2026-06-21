@extends('layouts.admin')

@section('title', 'Customer Directory | Velora ERP')

@section('content')
<div class="row g-4" ng-controller="AdminCustomerController">
    <div class="col-12">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <h5 class="font-heading fw-bold mb-0">Customer Directory</h5>
                
                <!-- Search bar -->
                <div class="input-group" style="width: 250px;">
                    <input type="text" class="form-control font-heading fs-7" placeholder="Search by name/phone..." ng-model="search" ng-change="fetchCustomers()">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle fs-7">
                    <thead>
                        <tr class="bg-light">
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email Address</th>
                            <th>Phone Number</th>
                            <th>Date Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="cust in customers">
                            <td>#@{{ cust.id }}</td>
                            <td><strong>@{{ cust.name }}</strong></td>
                            <td>@{{ cust.email }}</td>
                            <td>@{{ cust.phone }}</td>
                            <td>@{{ cust.created_at | date:'dd MMM yyyy' }}</td>
                        </tr>
                        <tr ng-show="customers.length === 0">
                            <td colspan="5" class="text-center text-muted py-4">No customers registered in DB.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4" ng-show="pagination.last_page > 1">
                <nav aria-label="Customers Pagination">
                    <ul class="pagination pagination-sm m-0">
                        <li class="page-item" ng-class="{'disabled': pagination.current_page === 1}">
                            <button class="page-link" ng-click="fetchCustomers(pagination.current_page - 1)">Previous</button>
                        </li>
                        <li class="page-item" ng-class="{'disabled': pagination.current_page === pagination.last_page}">
                            <button class="page-link" ng-click="fetchCustomers(pagination.current_page + 1)">Next</button>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>
@endsection
