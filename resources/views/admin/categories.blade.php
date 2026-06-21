@extends('layouts.admin')

@section('title', 'Category Management | Velora ERP')

@section('content')
<div class="row g-4" ng-controller="AdminCategoryController">
    <!-- Category Form -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white">
            <h5 class="font-heading fw-bold mb-4">
                <span ng-show="!editingCategory">Create New Category</span>
                <span ng-show="editingCategory">Edit Category: @{{ editingCategory.name }}</span>
            </h5>
            
            <form ng-submit="saveCategory()">
                <div class="mb-3">
                    <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Category Name</label>
                    <input type="text" class="form-control font-heading fs-7" placeholder="e.g. Cotton Leggings" ng-model="editingCategory ? editingCategory.name : newCategory.name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Slug</label>
                    <input type="text" class="form-control font-heading fs-7" placeholder="e.g. cotton-leggings" ng-model="editingCategory ? editingCategory.slug : newCategory.slug" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Parent Category</label>
                    <select class="form-select font-heading fs-7" ng-model="editingCategory ? editingCategory.parent_id : newCategory.parent_id">
                        <option value="">-- No Parent (Root Category) --</option>
                        <option ng-repeat="cat in categories" ng-value="cat.id" ng-if="!editingCategory || cat.id != editingCategory.id">@{{ cat.name }}</option>
                    </select>
                </div>
                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="catActiveCheck" ng-model="editingCategory ? editingCategory.is_active : newCategory.is_active">
                        <label class="form-check-label fs-7" for="catActiveCheck">Active & Visible in Shop</label>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-gold rounded-pill px-4 fs-7 font-heading w-100">Save</button>
                    <button type="button" class="btn btn-secondary rounded-pill px-4 fs-7 font-heading w-100" ng-show="editingCategory" ng-click="editingCategory = null">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Category Grid -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white">
            <h5 class="font-heading fw-bold mb-4">Categories Listing</h5>
            
            <div class="table-responsive">
                <table class="table align-middle fs-7">
                    <thead>
                        <tr class="bg-light">
                            <th>ID</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Parent Category</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="cat in categories">
                            <td>#@{{ cat.id }}</td>
                            <td>
                                <strong>@{{ cat.name }}</strong>
                                <span class="d-block text-muted fs-9" ng-show="cat.children.length > 0">@{{ cat.children.length }} Subcategories</span>
                            </td>
                            <td>@{{ cat.slug }}</td>
                            <td>
                                <span class="badge bg-secondary" ng-show="cat.parent_id">Subcategory</span>
                                <span class="badge bg-dark" ng-show="!cat.parent_id">Root</span>
                            </td>
                            <td>
                                <span class="badge" ng-class="{'bg-success': cat.is_active, 'bg-danger': !cat.is_active}">
                                    @{{ cat.is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-outline-dark btn-sm rounded-circle p-1 me-1" ng-click="editCategory(cat)" title="Edit"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-outline-danger btn-sm rounded-circle p-1" ng-click="deleteCategory(cat)" title="Delete"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                        <tr ng-show="categories.length === 0">
                            <td colspan="6" class="text-center text-muted py-4">No categories loaded.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
