@extends('layouts.admin')

@section('title', 'Product Review Approvals | Velora ERP')

@section('content')
<div class="row g-4" ng-controller="AdminReviewController">
    <div class="col-12">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white">
            <h5 class="font-heading fw-bold mb-4">Product Reviews Approval Registry</h5>
            
            <div class="table-responsive">
                <table class="table align-middle fs-7">
                    <thead>
                        <tr class="bg-light">
                            <th>Product Info</th>
                            <th>Review Title / Body</th>
                            <th>Rating</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th class="text-end" style="width: 300px;">Actions & Replies</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="rev in reviews">
                            <td>
                                <strong>@{{ rev.product.name }}</strong>
                                <span class="d-block text-muted fs-8">SKU: @{{ rev.product.sku }}</span>
                            </td>
                            <td>
                                <strong>@{{ rev.title || 'No Title' }}</strong>
                                <p class="text-muted fs-8 mb-2">@{{ rev.body }}</p>
                                
                                <div class="bg-light p-2.5 rounded border-start border-gold fs-8" ng-show="rev.admin_reply">
                                    <strong class="text-dark">Admin Reply:</strong> @{{ rev.admin_reply }}
                                </div>
                            </td>
                            <td>
                                <span class="text-gold"><i class="bi bi-star-fill"></i> @{{ rev.rating }}/5</span>
                            </td>
                            <td>@{{ rev.user.name || 'Guest User' }}</td>
                            <td>
                                <span class="badge bg-success" ng-show="rev.is_approved">Approved</span>
                                <span class="badge bg-warning text-dark" ng-show="!rev.is_approved">Pending Approval</span>
                            </td>
                            <td class="text-end">
                                <div class="d-flex flex-column gap-2">
                                    <div class="d-flex justify-content-end gap-1">
                                        <button class="btn btn-outline-success btn-sm rounded-pill font-heading fs-8 px-3" ng-show="!rev.is_approved" ng-click="approveReview(rev.id)">
                                            Approve Review
                                        </button>
                                    </div>
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control font-heading fs-8" placeholder="Type reply here..." ng-model="replyText[rev.id]">
                                        <button class="btn btn-dark font-heading fs-8" ng-click="submitReply(rev.id)">Reply</button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr ng-show="reviews.length === 0">
                            <td colspan="6" class="text-center text-muted py-4">No reviews recorded in DB yet.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
