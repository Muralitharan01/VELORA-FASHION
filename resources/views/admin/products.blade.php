@extends('layouts.admin')

@section('title', 'Product Catalog Management | Velora ERP')

@section('content')
<div class="row g-4" ng-controller="AdminProductController">
    <!-- List Column -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <h5 class="font-heading fw-bold mb-0">Products Catalog</h5>
                
                <!-- Search bar -->
                <div class="input-group style-search" style="width: 250px;">
                    <input type="text" class="form-control font-heading fs-7" placeholder="Search SKU or Name..." ng-model="searchQuery" ng-change="fetchProducts()">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle fs-7">
                    <thead>
                        <tr class="bg-light">
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Category</th>
                            <th>MRP / Selling</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="prod in products">
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img ng-src="@{{ prod.thumbnail || 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=50&q=80' }}" class="rounded shadow-sm" style="width: 35px; aspect-ratio: 3/4; object-fit: cover;" alt="">
                                    <div>
                                        <strong class="d-block">@{{ prod.name }}</strong>
                                        <span class="badge bg-gold text-dark uppercase fs-9" ng-show="prod.is_featured">Featured</span>
                                        <span class="badge bg-dark uppercase fs-9" ng-show="prod.is_new_arrival">New</span>
                                    </div>
                                </div>
                            </td>
                            <td><code>@{{ prod.sku }}</code></td>
                            <td>@{{ prod.category.name }}</td>
                            <td>
                                <span class="text-dark fw-bold">₹@{{ prod.selling_price }}</span>
                                <span class="d-block text-muted text-decoration-line-through fs-8">₹@{{ prod.mrp }}</span>
                            </td>
                            <td>
                                <span class="badge bg-success" ng-show="prod.stock > 10">@{{ prod.stock }} In Stock</span>
                                <span class="badge bg-danger" ng-show="prod.stock <= 10">@{{ prod.stock }} Low Stock</span>
                            </td>
                            <td>
                                <span class="badge" ng-class="{'bg-success': prod.is_active, 'bg-danger': !prod.is_active}">
                                    @{{ prod.is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-outline-danger btn-sm rounded-circle p-1" ng-click="deleteProduct(prod.id)" title="Delete"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                        <tr ng-show="products.length === 0">
                            <td colspan="7" class="text-center text-muted py-4">No products matching the query.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination Controls -->
            <div class="d-flex justify-content-center mt-4" ng-show="pagination.last_page > 1">
                <nav aria-label="Products Pagination">
                    <ul class="pagination pagination-sm m-0">
                        <li class="page-item" ng-class="{'disabled': pagination.current_page === 1}">
                            <button class="page-link" ng-click="fetchProducts(pagination.current_page - 1)">Previous</button>
                        </li>
                        <li class="page-item" ng-class="{'disabled': pagination.current_page === pagination.last_page}">
                            <button class="page-link" ng-click="fetchProducts(pagination.current_page + 1)">Next</button>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <!-- Product Form Column -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white">
            <h5 class="font-heading fw-bold mb-4">Add New Product</h5>
            
            <form ng-submit="saveProduct()">
                <div class="mb-3">
                    <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Product Name</label>
                    <input type="text" class="form-control font-heading fs-7" placeholder="Velora Luxe Cotton Leggings" ng-model="product.name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Slug</label>
                    <input type="text" class="form-control font-heading fs-7" placeholder="velora-luxe-cotton-leggings" ng-model="product.slug" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">SKU Code</label>
                    <input type="text" class="form-control font-heading fs-7" placeholder="VLR-CL-001" ng-model="product.sku" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Category</label>
                    <select class="form-select font-heading fs-7" ng-model="product.category_id" required>
                        <option value="">-- Select Category --</option>
                        <option ng-repeat="cat in categories" ng-value="cat.id">@{{ cat.name }}</option>
                    </select>
                </div>
                
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">MRP Price</label>
                        <input type="number" class="form-control font-heading fs-7" ng-model="product.mrp" required min="1">
                    </div>
                    <div class="col-6">
                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Selling Price</label>
                        <input type="number" class="form-control font-heading fs-7" ng-model="product.selling_price" required min="1">
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Stock Qty</label>
                        <input type="number" class="form-control font-heading fs-7" ng-model="product.stock" required min="0">
                    </div>
                    <div class="col-6">
                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Offer Badge</label>
                        <input type="text" class="form-control font-heading fs-7" placeholder="e.g. BESTSELLER" ng-model="product.offer_badge">
                    </div>
                </div>

                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="prodActiveCheck" ng-model="product.is_active" ng-init="product.is_active = true">
                        <label class="form-check-label fs-7" for="prodActiveCheck">Visible and Active in Shop</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-gold rounded-pill px-4 fs-7 font-heading w-100 py-2.5">Save Product SKU</button>
            </form>
        </div>
    </div>
</div>
@endsection
