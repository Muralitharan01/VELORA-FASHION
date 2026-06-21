@extends('layouts.app')

@section('title', 'My Account Profile | Velora')

@section('content')
<section class="py-5" style="background-color: var(--color-secondary); min-height: 85vh;" ng-controller="AccountController" ng-init="profile = { name: '{{ $user->name }}', email: '{{ $user->email }}', phone: '{{ $user->phone }}', dob: '{{ $user->dob }}', gender: '{{ $user->gender }}' }">
    <div class="container py-4">
        <!-- Dashboard Header -->
        <div class="row mb-5 align-items-end">
            <div class="col-md-8">
                <span class="text-gold font-heading uppercase fs-8 tracking-widest fw-semibold mb-2 d-inline-block" style="color: var(--color-gold) !important;">Member Dashboard</span>
                <h1 class="font-heading fw-bold mb-1 text-dark uppercase tracking-wider fs-2" style="color: var(--color-primary) !important; font-weight: 800 !important;">Welcome, {{ $user->name }}</h1>
                <p class="text-muted mb-0 fs-7" style="color: var(--color-text-muted) !important;">Manage your profile, track shipments, and request returns in your premium space.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <span class="fs-9 uppercase tracking-widest text-white border px-3 py-2 rounded-1 fw-bold" style="background-color: var(--color-primary) !important; border-color: var(--color-primary) !important;">
                    Velora Insider Elite
                </span>
            </div>
        </div>

        <div class="row g-4">
            <!-- Sidebar Panel Menu -->
            <div class="col-lg-3">
                <!-- User card -->
                <div class="card border-0 shadow-sm p-4 rounded-3 text-center mb-4 bg-white" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 75px; height: 75px; font-size: 1.6rem; font-weight: 700; font-family: var(--font-heading); background-color: var(--color-gold-light); color: var(--color-primary); box-shadow: 0 4px 15px rgba(92, 6, 18, 0.08);">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <h5 class="font-heading fw-bold mb-1 uppercase tracking-wider text-dark fs-6" style="color: var(--color-primary) !important;">{{ $user->name }}</h5>
                    <span class="text-muted fs-8" style="color: var(--color-text-muted) !important;">{{ $user->email }}</span>
                </div>

                <!-- Navigation List -->
                <div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-white" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
                    <div class="list-group list-group-flush font-heading fs-7">
                        <button class="list-group-item list-group-item-action py-3 px-4 active border-0 d-flex align-items-center gap-3" data-bs-toggle="pill" data-bs-target="#profile-tab" style="border-left: 3px solid var(--color-primary) !important; background-color: var(--color-gold-light) !important; color: var(--color-primary) !important;">
                            <i class="bi bi-person fs-5"></i> <span>My Profile</span>
                        </button>
                        <button class="list-group-item list-group-item-action py-3 px-4 border-0 d-flex align-items-center gap-3" data-bs-toggle="pill" data-bs-target="#orders-tab" style="border-left: 3px solid transparent; color: var(--color-text-dark) !important; background-color: transparent;">
                            <i class="bi bi-box-seam fs-5" style="color: var(--color-gold);"></i> <span>Order History</span>
                        </button>
                        <button class="list-group-item list-group-item-action py-3 px-4 border-0 d-flex align-items-center gap-3" data-bs-toggle="pill" data-bs-target="#address-tab" style="border-left: 3px solid transparent; color: var(--color-text-dark) !important; background-color: transparent;">
                            <i class="bi bi-geo-alt fs-5" style="color: var(--color-gold);"></i> <span>Manage Addresses</span>
                        </button>
                        <button class="list-group-item list-group-item-action py-3 px-4 border-0 d-flex align-items-center gap-3" data-bs-toggle="pill" data-bs-target="#returns-tab" style="border-left: 3px solid transparent; color: var(--color-text-dark) !important; background-color: transparent;">
                            <i class="bi bi-arrow-counterclockwise fs-5" style="color: var(--color-gold);"></i> <span>Returns & Exchanges</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Tab Contents Panel -->
            <div class="col-lg-9">
                <div class="tab-content" id="v-pills-tabContent">
                    
                    <!-- 1. Profile Tab -->
                    <div class="tab-pane fade show active" id="profile-tab" role="tabpanel">
                        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
                            <div class="border-bottom pb-3 mb-4" style="border-color: var(--color-border-light) !important;">
                                <h4 class="font-heading fw-bold mb-1 text-dark uppercase tracking-wider fs-5" style="color: var(--color-primary) !important;">Account Details</h4>
                                <p class="text-muted fs-8 mb-0" style="color: var(--color-text-muted) !important;">Update your basic information and profile parameters.</p>
                            </div>
                            
                            <form ng-submit="updateProfile()">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider">Full Name</label>
                                        <input type="text" class="form-control font-heading fs-7 py-2.5 bg-light border-0 px-3 rounded-2 text-dark" ng-model="profile.name" required style="outline: none;">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider">Phone Number</label>
                                        <input type="text" class="form-control font-heading fs-7 py-2.5 bg-light border-0 px-3 rounded-2 text-dark" ng-model="profile.phone" readonly style="cursor: not-allowed; opacity: 0.7;">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider">Email Address</label>
                                        <input type="email" class="form-control font-heading fs-7 py-2.5 bg-light border-0 px-3 rounded-2 text-dark" ng-model="profile.email" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider">Date of Birth</label>
                                        <input type="date" class="form-control font-heading fs-7 py-2.5 bg-light border-0 px-3 rounded-2 text-dark" ng-model="profile.dob">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider">Gender</label>
                                        <select class="form-select font-heading fs-7 py-2.5 bg-light border-0 px-3 rounded-2 text-dark" ng-model="profile.gender">
                                            <option value="">Select Gender</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-12 mt-4 pt-2 border-top" style="border-color: var(--color-border-light) !important;">
                                        <button type="submit" class="btn btn-gold rounded-pill px-5 py-2.5 font-heading fs-7 uppercase tracking-widest fw-semibold shadow-sm">Save Changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- 2. Orders Tab -->
                    <div class="tab-pane fade" id="orders-tab" role="tabpanel">
                        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
                            <div class="border-bottom pb-3 mb-4" style="border-color: var(--color-border-light) !important;">
                                <h4 class="font-heading fw-bold mb-1 text-dark uppercase tracking-wider fs-5" style="color: var(--color-primary) !important;">My Orders</h4>
                                <p class="text-muted fs-8 mb-0" style="color: var(--color-text-muted) !important;">Track and view invoices for all purchases.</p>
                            </div>
                            
                            @if($orders->count() == 0)
                                <div class="text-center py-5">
                                    <i class="bi bi-bag-x text-gold display-4 mb-3 d-inline-block"></i>
                                    <p class="text-muted fs-7 mb-0">You haven't placed any orders yet. Discover our premium leggings collections.</p>
                                </div>
                            @else
                                <div class="d-flex flex-column gap-4">
                                    @foreach($orders as $order)
                                        <div class="card border-0 rounded-3 p-4 bg-light position-relative overflow-hidden" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
                                            <!-- Top Order Info Row -->
                                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-3 border-bottom" style="border-color: var(--color-border-light) !important;">
                                                <div>
                                                    <span class="fw-bold font-heading text-dark fs-6 tracking-wide" style="color: var(--color-primary) !important;">Order #{{ $order->order_number }}</span>
                                                    <span class="text-muted fs-8 ms-3"><i class="bi bi-calendar3 me-1 text-gold"></i> {{ $order->created_at->format('M d, Y') }}</span>
                                                </div>
                                                <div>
                                                    @if($order->status === 'delivered')
                                                        <span class="badge bg-success text-white px-3 py-2 rounded-pill font-heading uppercase fs-9 tracking-widest fw-semibold">{{ $order->status }}</span>
                                                    @elseif($order->status === 'cancelled')
                                                        <span class="badge bg-danger text-white px-3 py-2 rounded-pill font-heading uppercase fs-9 tracking-widest fw-semibold">{{ $order->status }}</span>
                                                    @else
                                                        <span class="badge text-white px-3 py-2 rounded-pill font-heading uppercase fs-9 tracking-widest fw-semibold" style="background-color: var(--color-gold) !important;">{{ $order->status }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            <!-- Items Section -->
                                            <div class="row align-items-center g-3 mb-4">
                                                <div class="col-md-8">
                                                    <h6 class="fs-8 fw-bold uppercase font-heading text-muted mb-2 tracking-wider">Ordered Items</h6>
                                                    @foreach($order->items as $item)
                                                        <div class="d-flex align-items-center gap-3 mb-3">
                                                            <div class="bg-white rounded p-1 border shadow-xs" style="width: 50px; height: 65px; display: flex; align-items: center; justify-content: center; border-color: var(--color-border-light) !important;">
                                                                <img src="{{ $item->thumbnail }}" class="rounded" style="max-width: 100%; max-height: 100%; object-fit: cover;" alt="">
                                                            </div>
                                                            <div>
                                                                <span class="fs-7 fw-semibold text-dark d-block mb-1">{{ $item->product_name }}</span>
                                                                <span class="badge bg-white border text-muted uppercase fs-9 px-2 py-1 rounded-1" style="border-color: var(--color-border-light) !important;">{{ $item->variant_details }}</span>
                                                                <span class="text-muted fs-8 ms-2">x{{ $item->quantity }}</span>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <div class="col-md-4 text-md-end text-dark font-heading fw-bold fs-5">
                                                    <span class="fs-8 fw-normal text-muted uppercase block tracking-wider">Amount Paid</span>
                                                    <div class="text-dark fw-bold pt-1" style="color: var(--color-primary) !important;">₹{{ number_format($order->total, 2) }}</div>
                                                    <span class="fs-9 text-muted block fw-normal">Payment: {{ strtoupper($order->payment_method) }}</span>
                                                </div>
                                            </div>

                                            <!-- Premium Visual Tracking Timeline -->
                                            @if($order->status !== 'cancelled')
                                                <div class="my-4 pt-2">
                                                    <div class="position-relative">
                                                        <div class="progress" style="height: 3px; background-color: var(--color-border-light);">
                                                            @php
                                                                $percent = 0;
                                                                if($order->status == 'pending') $percent = 15;
                                                                elseif($order->status == 'processing') $percent = 50;
                                                                elseif($order->status == 'shipped') $percent = 80;
                                                                elseif($order->status == 'delivered') $percent = 100;
                                                            @endphp
                                                            <div class="progress-bar" role="progressbar" style="width: {{ $percent }}%; background-color: var(--color-primary) !important;" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
                                                        </div>
                                                        <!-- Timeline Steps Nodes -->
                                                        <div class="d-flex justify-content-between position-absolute top-50 start-0 end-0 translate-middle-y">
                                                            <!-- Step 1: Placed -->
                                                            <div class="text-center position-relative">
                                                                <div class="rounded-circle d-flex align-items-center justify-content-center border border-2 border-white {{ in_array($order->status, ['pending','processing','shipped','delivered']) ? 'text-white' : 'bg-secondary text-muted' }}" style="width: 24px; height: 24px; font-size: 0.75rem; background-color: {{ in_array($order->status, ['pending','processing','shipped','delivered']) ? 'var(--color-primary)' : '#fff' }} !important;">
                                                                    <i class="bi bi-check-lg"></i>
                                                                </div>
                                                                <span class="position-absolute top-100 start-50 translate-middle-x mt-2 font-heading uppercase fs-9 tracking-wider fw-bold text-dark">Placed</span>
                                                            </div>
                                                            <!-- Step 2: Processing -->
                                                            <div class="text-center position-relative">
                                                                <div class="rounded-circle d-flex align-items-center justify-content-center border border-2 border-white {{ in_array($order->status, ['processing','shipped','delivered']) ? 'text-white' : 'bg-white text-muted' }}" style="width: 24px; height: 24px; font-size: 0.75rem; background-color: {{ in_array($order->status, ['processing','shipped','delivered']) ? 'var(--color-primary)' : '#fff' }} !important;">
                                                                    <i class="bi bi-gear-fill"></i>
                                                                </div>
                                                                <span class="position-absolute top-100 start-50 translate-middle-x mt-2 font-heading uppercase fs-9 tracking-wider fw-bold text-dark">Processing</span>
                                                            </div>
                                                            <!-- Step 3: Shipped -->
                                                            <div class="text-center position-relative">
                                                                <div class="rounded-circle d-flex align-items-center justify-content-center border border-2 border-white {{ in_array($order->status, ['shipped','delivered']) ? 'text-white' : 'bg-white text-muted' }}" style="width: 24px; height: 24px; font-size: 0.75rem; background-color: {{ in_array($order->status, ['shipped','delivered']) ? 'var(--color-primary)' : '#fff' }} !important;">
                                                                    <i class="bi bi-truck"></i>
                                                                </div>
                                                                <span class="position-absolute top-100 start-50 translate-middle-x mt-2 font-heading uppercase fs-9 tracking-wider fw-bold text-dark">Shipped</span>
                                                            </div>
                                                            <!-- Step 4: Delivered -->
                                                            <div class="text-center position-relative">
                                                                <div class="rounded-circle d-flex align-items-center justify-content-center border border-2 border-white {{ $order->status == 'delivered' ? 'text-white' : 'bg-white text-muted' }}" style="width: 24px; height: 24px; font-size: 0.75rem; background-color: {{ $order->status == 'delivered' ? 'var(--color-primary)' : '#fff' }} !important;">
                                                                    <i class="bi bi-box2-heart-fill"></i>
                                                                </div>
                                                                <span class="position-absolute top-100 start-50 translate-middle-x mt-2 font-heading uppercase fs-9 tracking-wider fw-bold text-dark">Delivered</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div style="height: 35px;"></div>
                                                </div>
                                            @endif

                                            <!-- Tracking Details if Shipped -->
                                            @if($order->awb_code)
                                                <div class="mt-3 bg-white p-3 rounded-2 border border-start-3" style="border-color: var(--color-border-light) !important; border-left: 4px solid var(--color-gold) !important;">
                                                    <span class="fw-bold text-dark font-heading fs-7"><i class="bi bi-truck me-2 text-gold"></i> Shipment Tracking Info</span>
                                                    <div class="row g-2 mt-2 fs-7 align-items-center">
                                                        <div class="col-sm-6 text-muted">
                                                            Courier Partner: <span class="text-dark fw-semibold">{{ $order->courier_name }}</span><br>
                                                            AWB Code: <span class="text-dark fw-bold">{{ $order->awb_code }}</span>
                                                        </div>
                                                        <div class="col-sm-6 text-sm-end">
                                                            <a href="{{ $order->tracking_url }}" target="_blank" class="btn btn-gold rounded-pill font-heading fs-8 px-4 py-2 mt-2 mt-sm-0">Track Shipment</a>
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
                        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
                            <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4" style="border-color: var(--color-border-light) !important;">
                                <div>
                                    <h4 class="font-heading fw-bold mb-1 text-dark uppercase tracking-wider fs-5" style="color: var(--color-primary) !important;">Addresses</h4>
                                    <p class="text-muted fs-8 mb-0" style="color: var(--color-text-muted) !important;">Manage default delivery and billing address profiles.</p>
                                </div>
                                <button class="btn btn-gold rounded-pill font-heading fs-8 px-4 py-2" data-bs-toggle="modal" data-bs-target="#newAddressModal">
                                    <i class="bi bi-plus-lg me-1"></i> Add New
                                </button>
                            </div>
                            
                            <div class="row g-3">
                                @foreach($user->addresses as $addr)
                                    <div class="col-md-6">
                                        <div class="card p-3 rounded-3 h-100 bg-light" style="border: 1px solid var(--color-border-light) !important; border-radius: 12px !important; transition: var(--transition-smooth);">
                                            <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom" style="border-color: var(--color-border-light) !important;">
                                                <span class="fw-bold font-heading fs-7 text-dark" style="color: var(--color-primary) !important;">{{ $addr->full_name }}</span>
                                                <span class="badge uppercase fs-9 tracking-widest text-white px-2 py-1" style="background-color: var(--color-primary) !important;">{{ $addr->type }}</span>
                                            </div>
                                            <p class="text-muted fs-7 flex-grow-1 mb-3" style="line-height: 1.6;">
                                                {{ $addr->address_line1 }}<br>
                                                @if($addr->address_line2) {{ $addr->address_line2 }},<br> @endif
                                                {{ $addr->city }}, {{ $addr->state }} - <strong class="text-dark">{{ $addr->pincode }}</strong><br>
                                                <span class="text-dark">Phone:</span> {{ $addr->phone }}
                                            </p>
                                            <div class="d-flex gap-2 justify-content-between align-items-center border-top pt-2" style="border-color: var(--color-border-light) !important;">
                                                <div>
                                                    @if(!$addr->is_default)
                                                        <button class="btn btn-link text-decoration-none text-gold fs-8 p-0 font-heading fw-semibold uppercase tracking-wider" ng-click="makeDefaultAddress({{ $addr->id }})">Set Default</button>
                                                    @else
                                                        <span class="badge border uppercase fs-9 px-3 py-1.5 rounded-pill fw-bold text-gold" style="background-color: var(--color-gold-light) !important; border-color: var(--color-gold) !important;">Default</span>
                                                    @endif
                                                </div>
                                                <button class="btn btn-outline-danger btn-sm rounded-circle d-flex align-items-center justify-content-center p-2" ng-click="deleteAddress({{ $addr->id }})" title="Delete" style="width: 32px; height: 32px;">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- 4. Returns & Exchanges Tab -->
                    <div class="tab-pane fade" id="returns-tab" role="tabpanel">
                        <div class="card border-0 shadow-sm p-4 rounded-3 mb-4 bg-white" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
                            <div class="border-bottom pb-3 mb-4" style="border-color: var(--color-border-light) !important;">
                                <h4 class="font-heading fw-bold mb-1 text-dark uppercase tracking-wider fs-5" style="color: var(--color-primary) !important;">File Return or Exchange</h4>
                                <p class="text-muted fs-8 mb-0" style="color: var(--color-text-muted) !important;">Exchange or return products within 7 days of delivery.</p>
                            </div>
                            
                            <form ng-submit="submitReturn()" class="p-4 rounded-3 border" style="background-color: var(--color-gold-light); border-color: var(--color-gold) !important; border-radius: 12px !important;">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider mb-2">Select Order</label>
                                        <select class="form-select font-heading fs-7 py-2.5 bg-white border" ng-model="returnRequest.order_id" required style="border-color: var(--color-border-light) !important; border-radius: 8px !important;">
                                            <option value="">-- Choose Delivered Order --</option>
                                            @foreach($orders->where('status', 'delivered') as $o)
                                                <option value="{{ $o->id }}">Order #{{ $o->order_number }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider mb-2">Request Type</label>
                                        <select class="form-select font-heading fs-7 py-2.5 bg-white border" ng-model="returnRequest.type" required style="border-color: var(--color-border-light) !important; border-radius: 8px !important;">
                                            <option value="return">Return for Refund</option>
                                            <option value="exchange">Exchange for another size</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider mb-2">Reason for Return/Exchange</label>
                                        <textarea class="form-control font-heading fs-7 py-2.5 bg-white border" rows="3" ng-model="returnRequest.reason" required placeholder="Describe the size, comfort, or material issue detail..." style="border-color: var(--color-border-light) !important; border-radius: 8px !important; resize: none;"></textarea>
                                    </div>
                                    <div class="col-12 text-end">
                                        <button type="submit" class="btn btn-gold rounded-pill px-5 py-2.5 font-heading fs-7 uppercase tracking-widest fw-semibold shadow-sm">Submit Request</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Returns History List -->
                        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
                            <h4 class="font-heading fw-bold mb-3 uppercase tracking-wider fs-6 text-dark border-bottom pb-2" style="color: var(--color-primary) !important; border-color: var(--color-border-light) !important;">Returns History</h4>
                            @if($returns->count() == 0)
                                <p class="text-muted fs-7 mb-0">No return requests submitted yet.</p>
                            @else
                                <div class="table-responsive">
                                    <table class="table align-middle fs-7 text-dark mb-0">
                                        <thead>
                                            <tr class="bg-light font-heading uppercase fs-8 tracking-wider">
                                                <th class="py-3 px-3">Return ID</th>
                                                <th class="py-3">Order Number</th>
                                                <th class="py-3">Type</th>
                                                <th class="py-3">Reason</th>
                                                <th class="py-3">Status</th>
                                                <th class="py-3 text-end px-3">Submitted</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($returns as $r)
                                                <tr style="border-bottom: 1px solid var(--color-border-light);">
                                                    <td class="py-3 px-3 fw-bold">#RET-{{ $r->id }}</td>
                                                    <td class="py-3">#{{ $r->order->order_number }}</td>
                                                    <td class="py-3"><span class="badge border text-dark uppercase fs-9 tracking-wider px-2.5 py-1 bg-white">{{ $r->type }}</span></td>
                                                    <td class="py-3 text-truncate" style="max-width: 180px;" title="{{ $r->reason }}">{{ $r->reason }}</td>
                                                    <td class="py-3">
                                                        @if($r->status === 'approved')
                                                            <span class="badge bg-success text-white uppercase fs-9 px-3 py-1.5 rounded-pill">{{ $r->status }}</span>
                                                        @elseif($r->status === 'rejected')
                                                            <span class="badge bg-danger text-white uppercase fs-9 px-3 py-1.5 rounded-pill">{{ $r->status }}</span>
                                                        @else
                                                            <span class="badge text-dark uppercase fs-9 px-3 py-1.5 rounded-pill" style="background-color: var(--color-gold-light) !important;">{{ $r->status }}</span>
                                                        @endif
                                                    </td>
                                                    <td class="py-3 text-end px-3 text-muted fs-8">{{ $r->created_at->format('M d, Y') }}</td>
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
            <div class="modal-content border-0 shadow-lg" style="background-color: var(--color-secondary); border-radius: 16px; overflow: hidden;">
                <div class="modal-header border-0 py-3 px-4 text-white" style="background-color: var(--color-primary);">
                    <h5 class="modal-title font-heading fw-bold uppercase tracking-wider fs-6" id="newAddressModalLabel">Add Shipping Address</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <!-- Reuse Checkout modal controller function -->
                <form ng-submit="addNewAddress()">
                    <div class="modal-body p-4 bg-white">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider mb-1">Full Name</label>
                                <input type="text" class="form-control font-heading fs-7 py-2.5 bg-light border-0 px-3 rounded-2 text-dark" ng-model="newAddress.full_name" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider mb-1">Mobile Phone (10 digits)</label>
                                <input type="text" class="form-control font-heading fs-7 py-2.5 bg-light border-0 px-3 rounded-2 text-dark" ng-model="newAddress.phone" required pattern="[0-9]{10}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider mb-1">Address Line 1</label>
                                <input type="text" class="form-control font-heading fs-7 py-2.5 bg-light border-0 px-3 rounded-2 text-dark" ng-model="newAddress.address_line1" required placeholder="House No, Building, Street">
                            </div>
                            <div class="col-12">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider mb-1">Address Line 2 (Optional)</label>
                                <input type="text" class="form-control font-heading fs-7 py-2.5 bg-light border-0 px-3 rounded-2 text-dark" ng-model="newAddress.address_line2" placeholder="Locality, Landmark">
                            </div>
                            <div class="col-6">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider mb-1">City</label>
                                <input type="text" class="form-control font-heading fs-7 py-2.5 bg-light border-0 px-3 rounded-2 text-dark" ng-model="newAddress.city" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider mb-1">State</label>
                                <input type="text" class="form-control font-heading fs-7 py-2.5 bg-light border-0 px-3 rounded-2 text-dark" ng-model="newAddress.state" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider mb-1">Pincode</label>
                                <input type="text" class="form-control font-heading fs-7 py-2.5 bg-light border-0 px-3 rounded-2 text-dark" ng-model="newAddress.pincode" required pattern="[0-9]{6}">
                            </div>
                            <div class="col-6">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider mb-1">Address Type</label>
                                <select class="form-select font-heading fs-7 py-2.5 bg-light border-0 px-3 rounded-2 text-dark" ng-model="newAddress.type">
                                    <option value="home">Home (Delivery all day)</option>
                                    <option value="work">Office (Delivery 9 AM - 6 PM)</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-3 bg-light d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-secondary rounded-pill fs-7 font-heading px-4 py-2" data-bs-dismiss="modal" style="background-color: transparent; border: 1px solid #ddd; color: #555;">Cancel</button>
                        <button type="button" class="btn btn-gold rounded-pill fs-7 font-heading px-4 py-2" ng-click="addNewAddress()">Save Address</button>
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
