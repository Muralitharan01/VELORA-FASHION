@extends('layouts.app')

@section('title', 'My Account Profile | Velora')

@section('content')
<section class="py-5 bg-light" ng-controller="AccountController" ng-init="profile = { name: '{{ $user->name }}', email: '{{ $user->email }}', phone: '{{ $user->phone }}', dob: '{{ $user->dob }}', gender: '{{ $user->gender }}' }">
    <div class="container">
        
        <div class="row g-4">
            <!-- Sidebar Panel Menu -->
            <div class="col-lg-3">
                <div class="card border-0 shadow-sm p-4 rounded-3 text-center mb-4">
                    <div class="bg-gold text-dark rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; font-size: 1.5rem; font-weight: 700;">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <h5 class="font-heading fw-bold mb-1">{{ $user->name }}</h5>
                    <span class="text-muted fs-8">{{ $user->email }}</span>
                </div>

                <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                    <div class="list-group list-group-flush font-heading fs-7">
                        <button class="list-group-item list-group-item-action py-3 px-4 active border-0" data-bs-toggle="pill" data-bs-target="#profile-tab"><i class="bi bi-person me-2"></i>My Profile</button>
                        <button class="list-group-item list-group-item-action py-3 px-4 border-0" data-bs-toggle="pill" data-bs-target="#orders-tab"><i class="bi bi-box-seam me-2"></i>Order History</button>
                        <button class="list-group-item list-group-item-action py-3 px-4 border-0" data-bs-toggle="pill" data-bs-target="#address-tab"><i class="bi bi-geo-alt me-2"></i>Manage Addresses</button>
                        <button class="list-group-item list-group-item-action py-3 px-4 border-0" data-bs-toggle="pill" data-bs-target="#returns-tab"><i class="bi bi-arrow-counterclockwise me-2"></i>Returns & Exchanges</button>
                    </div>
                </div>
            </div>

            <!-- Tab Contents Panel -->
            <div class="col-lg-9">
                <div class="tab-content" id="v-pills-tabContent">
                    
                    <!-- 1. Profile Tab -->
                    <div class="tab-pane fade show active" id="profile-tab" role="tabpanel">
                        <div class="card border-0 shadow-sm p-4 rounded-3">
                            <h4 class="font-heading fw-bold mb-4 uppercase tracking-wider">Account Details</h4>
                            <form ng-submit="updateProfile()">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted">Full Name</label>
                                        <input type="text" class="form-control font-heading fs-7" ng-model="profile.name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted">Phone Number</label>
                                        <input type="text" class="form-control font-heading fs-7" ng-model="profile.phone" readonly>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted">Email Address</label>
                                        <input type="email" class="form-control font-heading fs-7" ng-model="profile.email" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted">Date of Birth</label>
                                        <input type="date" class="form-control font-heading fs-7" ng-model="profile.dob">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted">Gender</label>
                                        <select class="form-select font-heading fs-7" ng-model="profile.gender">
                                            <option value="">Select Gender</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-gold rounded-pill px-4 py-2.5 font-heading fs-7 uppercase tracking-wider">Save Changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- 2. Orders Tab -->
                    <div class="tab-pane fade" id="orders-tab" role="tabpanel">
                        <div class="card border-0 shadow-sm p-4 rounded-3">
                            <h4 class="font-heading fw-bold mb-4 uppercase tracking-wider">My Orders</h4>
                            @if($orders->count() == 0)
                                <p class="text-muted">You haven't placed any orders yet.</p>
                            @else
                                <div class="d-flex flex-column gap-3">
                                    @foreach($orders as $order)
                                        <div class="card border rounded-3 p-3">
                                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 border-bottom pb-2">
                                                <div>
                                                    <span class="fw-bold font-heading text-dark fs-6">Order #{{ $order->order_number }}</span>
                                                    <span class="text-muted fs-8 ms-2">Placed: {{ $order->created_at->format('M d, Y') }}</span>
                                                </div>
                                                <span class="badge bg-gold text-dark fs-8 font-heading uppercase">{{ $order->status }}</span>
                                            </div>
                                            
                                            <!-- Items Row -->
                                            <div class="row align-items-center g-3">
                                                <div class="col-md-8">
                                                    @foreach($order->items as $item)
                                                        <div class="d-flex align-items-center gap-2 mb-2">
                                                            <img src="{{ $item->thumbnail }}" class="rounded" style="width: 35px; aspect-ratio: 3/4; object-fit: cover;" alt="">
                                                            <span class="fs-7 text-dark">{{ $item->product_name }} ({{ $item->variant_details }}) x {{ $item->quantity }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <div class="col-md-4 text-md-end text-dark font-heading fw-bold fs-6">
                                                    Total: ₹{{ number_format($order->total, 2) }}
                                                </div>
                                            </div>

                                            <!-- Tracking Details if Shipped -->
                                            @if($order->awb_code)
                                                <div class="mt-3 bg-light p-3 rounded fs-7 border-start border-gold">
                                                    <span class="fw-bold text-dark font-heading"><i class="bi bi-truck me-2"></i>Shipment Tracking Details:</span>
                                                    <div class="row g-2 mt-1">
                                                        <div class="col-6 text-muted">Courier</div>
                                                        <div class="col-6 text-dark text-end">{{ $order->courier_name }}</div>
                                                        <div class="col-6 text-muted">AWB Code</div>
                                                        <div class="col-6 text-dark text-end"><strong>{{ $order->awb_code }}</strong></div>
                                                        <div class="col-12 text-end mt-2">
                                                            <a href="{{ $order->tracking_url }}" target="_blank" class="btn btn-outline-dark btn-sm rounded-pill font-heading fs-8 px-3">Track Shipment</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- 3. Address Tab -->
                    <div class="tab-pane fade" id="address-tab" role="tabpanel">
                        <div class="card border-0 shadow-sm p-4 rounded-3">
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <h4 class="font-heading fw-bold mb-0 uppercase tracking-wider">Addresses</h4>
                                <button class="btn btn-outline-dark btn-sm rounded-pill font-heading fs-8 px-4" data-bs-toggle="modal" data-bs-target="#newAddressModal">Add New Address</button>
                            </div>
                            
                            <div class="row g-3">
                                @foreach($user->addresses as $addr)
                                    <div class="col-md-6">
                                        <div class="card border p-3 rounded-3 h-100">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <span class="fw-bold font-heading fs-6">{{ $addr->full_name }}</span>
                                                <span class="badge bg-dark uppercase fs-9">{{ $addr->type }}</span>
                                            </div>
                                            <p class="text-muted fs-7 flex-grow-1" style="line-height: 1.5;">
                                                {{ $addr->address_line1 }}, {{ $addr->address_line2 ? $addr->address_line2 . ',' : '' }}<br>
                                                {{ $addr->city }}, {{ $addr->state }} - {{ $addr->pincode }}<br>
                                                Phone: {{ $addr->phone }}
                                            </p>
                                            <div class="d-flex gap-2 justify-content-end mt-2 border-top pt-2">
                                                @if(!$addr->is_default)
                                                    <button class="btn btn-outline-secondary btn-sm rounded-pill fs-8 font-heading px-3" ng-click="makeDefaultAddress({{ $addr->id }})">Set Default</button>
                                                @else
                                                    <span class="badge bg-gold text-dark uppercase fs-9 py-2 px-3 rounded-pill mt-1">Default Address</span>
                                                @endif
                                                <button class="btn btn-outline-danger btn-sm rounded-circle p-1" ng-click="deleteAddress({{ $addr->id }})" title="Delete"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- 4. Returns & Exchanges Tab -->
                    <div class="tab-pane fade" id="returns-tab" role="tabpanel">
                        <div class="card border-0 shadow-sm p-4 rounded-3 mb-4">
                            <h4 class="font-heading fw-bold mb-3 uppercase tracking-wider">File Return / Exchange</h4>
                            <p class="text-muted fs-7">You can return or exchange any item within 7 days of delivery.</p>
                            
                            <form ng-submit="submitReturn()" class="border p-3 rounded-3 bg-white">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Select Order</label>
                                        <select class="form-select font-heading fs-7" ng-model="returnRequest.order_id" required>
                                            <option value="">-- Choose Delivered Order --</option>
                                            @foreach($orders->where('status', 'delivered') as $o)
                                                <option value="{{ $o->id }}">Order #{{ $o->order_number }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Select Request Type</label>
                                        <select class="form-select font-heading fs-7" ng-model="returnRequest.type" required>
                                            <option value="return">Return for Refund</option>
                                            <option value="exchange">Exchange for another size</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Reason for return/exchange</label>
                                        <textarea class="form-control font-heading fs-7" rows="3" ng-model="returnRequest.reason" required placeholder="Item is too large, item is damaged, etc."></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-dark rounded-pill px-4 py-2.5 font-heading fs-7 uppercase tracking-wider">Submit Request</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Returns History List -->
                        <div class="card border-0 shadow-sm p-4 rounded-3">
                            <h4 class="font-heading fw-bold mb-3 uppercase tracking-wider">Returns Status & History</h4>
                            @if($returns->count() == 0)
                                <p class="text-muted">No return requests submitted yet.</p>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle fs-7">
                                        <thead>
                                            <tr class="bg-light">
                                                <th>Return ID</th>
                                                <th>Order ID</th>
                                                <th>Type</th>
                                                <th>Reason</th>
                                                <th>Status</th>
                                                <th>Submitted</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($returns as $r)
                                                <tr>
                                                    <td><strong>#RET-{{ $r->id }}</strong></td>
                                                    <td>#{{ $r->order->order_number }}</td>
                                                    <td class="text-uppercase">{{ $r->type }}</td>
                                                    <td class="text-truncate" style="max-width: 150px;" title="{{ $r->reason }}">{{ $r->reason }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $r->status === 'approved' ? 'success' : ($r->status === 'rejected' ? 'danger' : 'warning') }}">{{ $r->status }}</span>
                                                    </td>
                                                    <td>{{ $r->created_at->format('M d, Y') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <!-- Modal to Add Shipping Address -->
    <div class="modal fade" id="newAddressModal" tabindex="-1" aria-labelledby="newAddressModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title font-heading fw-bold" id="newAddressModalLabel">Add Shipping Address</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <!-- Reuse Checkout modal controller function -->
                <form ng-submit="addNewAddress()">
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Full Name</label>
                                <input type="text" class="form-control font-heading fs-7" ng-model="newAddress.full_name" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Mobile Phone (10 digits)</label>
                                <input type="text" class="form-control font-heading fs-7" ng-model="newAddress.phone" required pattern="[0-9]{10}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Address Line 1</label>
                                <input type="text" class="form-control font-heading fs-7" ng-model="newAddress.address_line1" required placeholder="House No, Building, Street">
                            </div>
                            <div class="col-12">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Address Line 2 (Optional)</label>
                                <input type="text" class="form-control font-heading fs-7" ng-model="newAddress.address_line2" placeholder="Locality, Landmark">
                            </div>
                            <div class="col-6">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">City</label>
                                <input type="text" class="form-control font-heading fs-7" ng-model="newAddress.city" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">State</label>
                                <input type="text" class="form-control font-heading fs-7" ng-model="newAddress.state" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Pincode</label>
                                <input type="text" class="form-control font-heading fs-7" ng-model="newAddress.pincode" required pattern="[0-9]{6}">
                            </div>
                            <div class="col-6">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Address Type</label>
                                <select class="form-select font-heading fs-7" ng-model="newAddress.type">
                                    <option value="home">Home (Delivery all day)</option>
                                    <option value="work">Office (Delivery 9 AM - 6 PM)</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3 bg-light">
                        <button type="button" class="btn btn-secondary rounded-pill fs-7 font-heading px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-gold rounded-pill fs-7 font-heading px-4" ng-click="addNewAddress()">Save Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    // Extend AccountController to support address adding on account view
    app.controller('AccountController', ['$scope', '$http', '$window', function($scope, $http, $window) {
        $scope.profile = { name: '{{ $user->name }}', email: '{{ $user->email }}', phone: '{{ $user->phone }}', dob: '{{ $user->dob }}', gender: '{{ $user->gender }}' };
        $scope.newAddress = { full_name: '', phone: '', address_line1: '', address_line2: '', city: '', state: '', pincode: '', country: 'India', type: 'home', is_default: false };
        $scope.returnRequest = { order_id: '', order_item_id: '', type: 'return', reason: '' };

        $scope.updateProfile = function() {
            $scope.$parent.isLoading = true;
            $http.put('/api/customer/profile', $scope.profile)
                .then(function() {
                    $scope.showAlert('Profile updated successfully.', 'success');
                })
                .catch(function() {
                    $scope.showAlert('Failed to update profile.', 'danger');
                })
                .finally(function() {
                    $scope.$parent.isLoading = false;
                });
        };

        $scope.addNewAddress = function() {
            $scope.$parent.isLoading = true;
            $http.post('/api/addresses', $scope.newAddress)
                .then(function() {
                    $scope.showAlert('Address added successfully.', 'success');
                    $window.location.reload();
                })
                .catch(function() {
                    $scope.showAlert('Failed to add address.', 'danger');
                })
                .finally(function() {
                    $scope.$parent.isLoading = false;
                });
        };

        $scope.deleteAddress = function(id) {
            if (!confirm('Are you sure you want to delete this address?')) return;
            $scope.$parent.isLoading = true;
            $http.delete(`/api/addresses/${id}`)
                .then(function() {
                    $scope.showAlert('Address deleted.', 'success');
                    $window.location.reload();
                })
                .finally(function() {
                    $scope.$parent.isLoading = false;
                });
        };

        $scope.makeDefaultAddress = function(id) {
            $scope.$parent.isLoading = true;
            $http.post(`/api/addresses/${id}/default`)
                .then(function() {
                    $scope.showAlert('Default address updated.', 'success');
                    $window.location.reload();
                })
                .finally(function() {
                    $scope.$parent.isLoading = false;
                });
        };

        $scope.submitReturn = function() {
            $scope.$parent.isLoading = true;
            $http.post('/api/returns', $scope.returnRequest)
                .then(function() {
                    $scope.showAlert('Return request filed successfully.', 'success');
                    $window.location.reload();
                })
                .catch(function(err) {
                    $scope.showAlert(err.data.message || 'Failed to submit return request.', 'danger');
                })
                .finally(function() {
                    $scope.$parent.isLoading = false;
                });
        };
    }]);
</script>
@endsection
