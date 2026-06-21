@extends('layouts.admin')

@section('title', 'Promo Coupons | Velora ERP')

@section('content')
<div class="row g-4" ng-controller="AdminCouponController">
    <!-- Form Column -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white">
            <h5 class="font-heading fw-bold mb-4">Create Promo Coupon</h5>
            
            <form ng-submit="saveCoupon()">
                <div class="mb-3">
                    <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Coupon Code</label>
                    <input type="text" class="form-control font-heading fs-7 uppercase" placeholder="e.g. VELORA20" ng-model="newCoupon.code" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Discount Type</label>
                    <select class="form-select font-heading fs-7" ng-model="newCoupon.discount_type" required>
                        <option value="percentage">Percentage (%)</option>
                        <option value="fixed">Fixed Value (₹)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Discount Value</label>
                    <input type="number" class="form-control font-heading fs-7" ng-model="newCoupon.discount_amount" required min="1">
                </div>
                <div class="mb-3">
                    <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Min Purchase Required (₹)</label>
                    <input type="number" class="form-control font-heading fs-7" ng-model="newCoupon.min_purchase" required min="0">
                </div>
                <div class="mb-3">
                    <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Max Discount Limit (₹)</label>
                    <input type="number" class="form-control font-heading fs-7" ng-model="newCoupon.max_discount" required min="0">
                </div>
                <div class="mb-3">
                    <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Expiry Date</label>
                    <input type="date" class="form-control font-heading fs-7" ng-model="newCoupon.expires_at" required>
                </div>
                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="couponActiveCheck" ng-model="newCoupon.is_active" ng-init="newCoupon.is_active = true">
                        <label class="form-check-label fs-7" for="couponActiveCheck">Active & Redeemable</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-gold rounded-pill px-4 fs-7 font-heading w-100 py-2.5">Save Coupon</button>
            </form>
        </div>
    </div>

    <!-- Listing Column -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white">
            <h5 class="font-heading fw-bold mb-4">Saved Coupons Registry</h5>
            
            <div class="table-responsive">
                <table class="table align-middle fs-7">
                    <thead>
                        <tr class="bg-light">
                            <th>Code</th>
                            <th>Discount</th>
                            <th>Min Spend</th>
                            <th>Expiry</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="cp in coupons">
                            <td><strong class="font-heading text-dark">@{{ cp.code }}</strong></td>
                            <td>
                                <span ng-show="cp.discount_type == 'percentage'">@{{ cp.discount_amount }}%</span>
                                <span ng-show="cp.discount_type != 'percentage'">₹@{{ cp.discount_amount }}</span>
                            </td>
                            <td>₹@{{ cp.min_purchase }}</td>
                            <td>@{{ cp.expires_at | date:'dd MMM yyyy' }}</td>
                            <td>
                                <span class="badge" ng-class="{'bg-success': cp.is_active, 'bg-danger': !cp.is_active}">
                                    @{{ cp.is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-outline-danger btn-sm rounded-circle p-1" ng-click="deleteCoupon(cp.id)" title="Delete"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                        <tr ng-show="coupons.length === 0">
                            <td colspan="6" class="text-center text-muted py-4">No coupons configured in DB yet.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
