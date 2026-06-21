@extends('layouts.admin')

@section('title', 'Category Management | Velora ERP')

@section('content')
<!-- Header Section -->
<div class="row mb-5 align-items-center">
    <div class="col-md-8">
        <span class="text-gold font-heading uppercase fs-8 tracking-widest fw-semibold mb-1 d-inline-block" style="color: var(--color-gold) !important;">Catalog Structure</span>
        <h1 class="font-heading fw-bold mb-1 text-dark uppercase tracking-wider fs-3" style="color: var(--color-primary) !important; font-weight: 800 !important;">Category Management</h1>
        <p class="text-muted mb-0 fs-7" style="color: var(--color-text-muted) !important;">Manage main collections, product lines, and navigation categories.</p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <span class="fs-9 uppercase tracking-widest text-white border px-3 py-2 rounded-1 fw-bold" style="background-color: var(--color-primary) !important; border-color: var(--color-primary) !important;">
            Taxonomy Settings
        </span>
    </div>
</div>

<div class="row g-4" ng-controller="AdminCategoryController">
    <!-- Category Form -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
            <div class="border-bottom pb-3 mb-4" style="border-color: var(--color-border-light) !important;">
                <h5 class="font-heading fw-bold mb-1 uppercase tracking-wider fs-6 text-dark" style="color: var(--color-primary) !important;">
                    <span ng-show="!editingCategory">Create Category</span>
                    <span ng-show="editingCategory">Edit Category</span>
                </h5>
                <p class="text-muted fs-8 mb-0" ng-show="!editingCategory" style="color: var(--color-text-muted) !important;">Add a new category to the leggings catalog.</p>
                <p class="text-gold fs-8 mb-0 fw-semibold" ng-show="editingCategory">Editing: @{{ editingCategory.name }}</p>
            </div>
            
            <form ng-submit="saveCategory()">
                <div class="mb-3.5">
                    <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider mb-2">Category Name</label>
                    <input type="text" class="form-control font-heading fs-7 py-2.5 bg-light border-0 px-3 rounded-2 text-dark" placeholder="e.g. Compression Leggings" ng-model="editingCategory ? editingCategory.name : newCategory.name" required style="outline: none;">
                </div>
                <div class="mb-3.5">
                    <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider mb-2">Slug URL (Auto-friendly)</label>
                    <input type="text" class="form-control font-heading fs-7 py-2.5 bg-light border-0 px-3 rounded-2 text-dark" placeholder="e.g. compression-leggings" ng-model="editingCategory ? editingCategory.slug : newCategory.slug" required style="outline: none;">
                </div>
                <div class="mb-4">
                    <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted tracking-wider mb-2">Parent Category</label>
                    <select class="form-select font-heading fs-7 py-2.5 bg-light border-0 px-3 rounded-2 text-dark" ng-model="editingCategory ? editingCategory.parent_id : newCategory.parent_id" style="outline: none;">
                        <option value="">-- No Parent (Root Category) --</option>
                        <option ng-repeat="cat in categories" ng-value="cat.id" ng-if="!editingCategory || cat.id != editingCategory.id">@{{ cat.name }}</option>
                    </select>
                </div>
                <div class="mb-4 bg-light p-3 rounded-2 border" style="border-color: var(--color-border-light) !important;">
                    <div class="form-check form-switch m-0">
                        <input class="form-check-input" type="checkbox" id="catActiveCheck" ng-model="editingCategory ? editingCategory.is_active : newCategory.is_active" style="cursor: pointer;">
                        <label class="form-check-label fs-7 fw-semibold font-heading uppercase text-muted tracking-wider ms-2" for="catActiveCheck" style="cursor: pointer; color: var(--color-text-muted) !important;">Active & Visible</label>
                    </div>
                </div>

                <div class="d-flex flex-column gap-2">
                    <button type="submit" class="btn btn-gold rounded-pill py-2.5 fs-7 font-heading uppercase tracking-wider w-100 fw-bold shadow-xs">
                        <i class="bi bi-check-lg me-1"></i> Save Category
                    </button>
                    <button type="button" class="btn btn-outline-secondary rounded-pill py-2.5 fs-7 font-heading uppercase tracking-wider w-100 fw-semibold" ng-show="editingCategory" ng-click="editingCategory = null" style="border-radius: 50px !important;">
                        Cancel Edit
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Category Listing -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important;">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4" style="border-color: var(--color-border-light) !important;">
                <div>
                    <h5 class="font-heading fw-bold mb-1 uppercase tracking-wider fs-6 text-dark" style="color: var(--color-primary) !important;">Category Listing</h5>
                    <p class="text-muted fs-8 mb-0" style="color: var(--color-text-muted) !important;">Total hierarchy loaded in memory.</p>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table align-middle fs-7 text-dark mb-0">
                    <thead>
                        <tr class="bg-light font-heading uppercase fs-8 tracking-wider">
                            <th class="py-3 px-3">ID</th>
                            <th class="py-3">Category Name</th>
                            <th class="py-3">Slug</th>
                            <th class="py-3">Type</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 text-end px-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="cat in categories" style="border-bottom: 1px solid var(--color-border-light);">
                            <td class="py-3 px-3 text-muted">#@{{ cat.id }}</td>
                            <td class="py-3">
                                <span class="fw-bold d-block text-dark" style="color: var(--color-primary) !important;">@{{ cat.name }}</span>
                                <span class="badge bg-gold-light text-gold uppercase fs-9 tracking-wider py-1 px-2 rounded mt-1 d-inline-block" ng-show="cat.children.length > 0" style="background-color: var(--color-gold-light) !important; color: var(--color-gold) !important;">
                                    @{{ cat.children.length }} Subcategories
                                </span>
                            </td>
                            <td class="py-3 text-muted">@{{ cat.slug }}</td>
                            <td class="py-3">
                                <span class="badge uppercase fs-9 tracking-widest px-2.5 py-1 text-white" style="background-color: var(--color-gold) !important;" ng-show="cat.parent_id">Sub</span>
                                <span class="badge uppercase fs-9 tracking-widest px-2.5 py-1 text-white" style="background-color: var(--color-primary) !important;" ng-show="!cat.parent_id">Root</span>
                            </td>
                            <td class="py-3">
                                <span class="badge uppercase fs-9 tracking-wider px-3 py-1.5 rounded-pill" ng-class="{'bg-success text-white': cat.is_active, 'bg-danger text-white': !cat.is_active}">
                                    @{{ cat.is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="py-3 text-end px-3">
                                <div class="d-flex gap-2 justify-content-end">
                                    <button class="btn btn-outline-dark btn-sm rounded-circle d-flex align-items-center justify-content-center p-2" ng-click="editCategory(cat)" title="Edit" style="width: 32px; height: 32px; border-color: var(--color-border-light) !important;">
                                        <i class="bi bi-pencil" style="color: var(--color-primary);"></i>
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm rounded-circle d-flex align-items-center justify-content-center p-2" ng-click="deleteCategory(cat)" title="Delete" style="width: 32px; height: 32px;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr ng-show="categories.length === 0">
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-tags text-gold display-5 mb-2 d-inline-block"></i>
                                <p class="mb-0 fs-7">No categories found in the database catalog.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
