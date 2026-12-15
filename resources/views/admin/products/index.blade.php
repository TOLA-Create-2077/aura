@extends('layouts.admin')

@section('header', 'Manage Products')

@section('content')
<style>
    /* --- Custom Component Overrides --- */
    .pagination-wrapper {
        display: flex;
        gap: 4px;
        align-items: center;
    }
</style>

{{-- NOTE: Success alert is rendered globally in layouts.admin.
     Do NOT re-render it here, otherwise it shows twice. --}}

<div class="page-header-row">
    <div class="page-header-titles">
        <h2>Menu Items</h2>
        <p>Manage your restaurant dishes, prices, and descriptions</p>
    </div>
    <button type="button" class="btn-primary" onclick="openCreateModal()">
        <i class="fa-solid fa-plus"></i> Add Product
    </button>
</div>

<!-- SEARCH AND FILTER BAR -->
<div class="management-card" style="margin-bottom: 20px; padding: 16px;">
    <form method="GET" action="{{ route('admin.products.index') }}" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 220px; position: relative;">
            <i class="fa-solid fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-secondary);"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products by name..."
                style="width: 100%; padding: 10px 12px 10px 38px; font-size: 14px; border: 1px solid var(--border-color); border-radius: 10px; outline: none;">
        </div>

        <div style="min-width: 180px;">
            <select name="category" onchange="this.form.submit()"
                style="width: 100%; padding: 10px 12px; font-size: 14px; border: 1px solid var(--border-color); border-radius: 10px; outline: none; background: #fff;">
                <option value="">All Categories</option>
                @foreach($categories ?? [] as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn-secondary" style="padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; background: #f3f4f6; border: 1px solid #d1d5db; cursor: pointer;">
            Filter
        </button>

        @if(request('search') || request('category'))
            <a href="{{ route('admin.products.index') }}" style="font-size: 13px; color: var(--text-secondary); text-decoration: underline;">Reset</a>
        @endif
    </form>
</div>

<div class="management-card">
    <div class="table-container">
        <table class="modern-table">
            <thead>
                <tr>
                    <th style="width: 70px;">Image</th>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        @if(!empty($product->image_path))
                            <img src="{{ $product->image_path }}" alt="{{ $product->name }}" class="product-thumb" style="width: 40px; height: 40px; object-fit: cover; border-radius: 8px;">
                        @else
                            <div class="thumb-placeholder" style="width: 40px; height: 40px; background: #f3f4f6; display: flex; align-items: center; justify-content: center; border-radius: 8px; color: #9ca3af;">
                                <i class="fa-solid fa-utensils"></i>
                            </div>
                        @endif
                    </td>
                    <td style="font-weight: 600; color: var(--text-secondary);">#{{ $product->id }}</td>
                    <td style="font-weight: 700;">{{ $product->name }}</td>
                    <td style="font-weight: 600; color: #ec4899;">${{ number_format($product->price ?? 0, 2) }}</td>
                    <td style="color: var(--text-secondary); max-width: 300px;">{{ \Illuminate\Support\Str::limit($product->description, 60) }}</td>
                    <td>
                        <div class="action-btns" style="justify-content: flex-end;">
                            <button type="button" class="btn-icon btn-edit" title="Edit"
                                onclick="openEditModal(
                                    '{{ $product->id }}',
                                    '{{ addslashes($product->name) }}',
                                    '{{ $product->price ?? 0 }}',
                                    '{{ addslashes($product->description) }}',
                                    '{{ $product->category_id }}'
                                )">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>

                            <!-- Trigger Delete Modal (carries all current filters) -->
                            <button type="button" class="btn-icon btn-delete" title="Delete"
                                onclick="openDeleteModal('{{ route('admin.products.destroy', array_filter([
                                    $product->id,
                                    'page' => request('page', 1),
                                    'search' => request('search'),
                                    'category' => request('category'),
                                ])) }}', '{{ addslashes($product->name) }}')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fa-solid fa-utensils"></i></div>
                            <h3 class="empty-title">No products found</h3>
                            <p class="empty-desc">There are currently no menu items added to the system matching your criteria.</p>
                            <button type="button" class="btn-primary" onclick="openCreateModal()">
                                <i class="fa-solid fa-plus"></i> Add Product
                            </button>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- CUSTOM INLINE PAGINATION CONTAINER -->
    @if($products->hasPages())
        <div style="padding: 16px 20px; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div style="font-size: 13px; color: var(--text-secondary);">
                Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} entries
            </div>

            <div class="pagination-wrapper">
                {{-- Previous Page Link --}}
                @if ($products->onFirstPage())
                    <span style="padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #9CA3AF; background-color: #F9FAFB; border: 1px solid #E5E7EB; cursor: not-allowed;">&laquo; Previous</span>
                @else
                    <a href="{{ $products->previousPageUrl() }}" style="padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #4B5563; background-color: #ffffff; border: 1px solid #E5E7EB; text-decoration: none; transition: all 0.2s ease;">&laquo; Previous</a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                    @if ($page == $products->currentPage())
                        <span style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #ffffff; background-color: #A93055; border-color: #A93055; box-shadow: 0 4px 10px rgba(169, 48, 85, 0.2);">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #4B5563; background-color: #ffffff; border: 1px solid #E5E7EB; text-decoration: none; transition: all 0.2s ease;">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($products->hasMorePages())
                    <a href="{{ $products->nextPageUrl() }}" style="padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #4B5563; background-color: #ffffff; border: 1px solid #E5E7EB; text-decoration: none; transition: all 0.2s ease;">Next &raquo;</a>
                @else
                    <span style="padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #9CA3AF; background-color: #F9FAFB; border: 1px solid #E5E7EB; cursor: not-allowed;">Next &raquo;</span>
                @endif
            </div>
        </div>
    @endif
</div>

<!-- CREATE/EDIT MODAL POPUP -->
<div id="productModal" class="modal-overlay" style="display: none;">
    <div class="modal-container" style="max-width: 500px;">
        <div class="modal-header">
            <h3 id="modalTitle">Add New Product</h3>
            <button type="button" class="modal-close" onclick="closeModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="productForm" method="POST" action="" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            {{-- Preserve filters across submit --}}
            <input type="hidden" name="page"     value="{{ request('page', 1) }}">
            <input type="hidden" name="search"   value="{{ request('search') }}">
            <input type="hidden" name="category" value="{{ request('category') }}">

            <div class="form-group" style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-main); margin-bottom: 6px;">Product Name</label>
                <input type="text" name="name" id="productName" required class="form-input" placeholder="e.g. Grilled Chicken"
                    style="width: 100%; padding: 10px 12px; font-size: 14px; border: 1px solid var(--border-color); border-radius: 10px; outline: none;">
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-main); margin-bottom: 6px;">Category</label>
                <select name="category_id" id="productCategory" required class="form-input"
                    style="width: 100%; padding: 10px 12px; font-size: 14px; border: 1px solid var(--border-color); border-radius: 10px; outline: none; background: #fff;">
                    <option value="">Select Category</option>
                    @foreach($categories ?? [] as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-main); margin-bottom: 6px;">Price ($)</label>
                <input type="number" step="0.01" name="price" id="productPrice" required class="form-input" placeholder="e.g. 15.00"
                    style="width: 100%; padding: 10px 12px; font-size: 14px; border: 1px solid var(--border-color); border-radius: 10px; outline: none;">
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-main); margin-bottom: 6px;">Description</label>
                <textarea name="description" id="productDescription" rows="3" class="form-input" placeholder="Brief description of the dish..."
                    style="width: 100%; padding: 10px 12px; font-size: 14px; border: 1px solid var(--border-color); border-radius: 10px; outline: none; resize: vertical;"></textarea>
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label class="form-label" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-main); margin-bottom: 6px;">Product Image (Up to 10MB)</label>
                <input type="file" name="image" class="form-input" style="font-size: 13px;">
            </div>

            <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="btn-secondary" onclick="closeModal()"
                    style="padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; background: #FFFFFF; color: #374151; border: 1px solid #D1D5DB; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" class="btn-primary" id="modalSubmitBtn">
                    Save Product
                </button>
            </div>
        </form>
    </div>
</div>

<!-- DELETE CONFIRMATION MODAL POPUP -->
<div id="deleteModal" class="modal-overlay" style="display: none;">
    <div class="modal-container" style="max-width: 400px; text-align: center; padding: 30px;">
        <div style="width: 55px; height: 55px; background: #FEE2E2; color: #EF4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 16px auto;">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3 style="font-size: 18px; font-weight: 700; color: var(--text-main); margin-bottom: 8px;">Delete Product</h3>
        <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 24px;">
            Are you sure you want to delete <span id="deleteProductName" style="font-weight: 600; color: var(--text-main);"></span>? This action cannot be undone.
        </p>

        <form id="deleteForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div style="display: flex; gap: 10px; justify-content: center;">
                <button type="button" class="btn-secondary" onclick="closeDeleteModal()"
                    style="flex: 1; padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; background: #FFFFFF; color: #374151; border: 1px solid #D1D5DB; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit"
                    style="flex: 1; padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; background: #EF4444; color: #FFFFFF; border: none; cursor: pointer;">
                    Yes, Delete
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Styles -->
<style>
    .modal-overlay {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(15, 23, 42, 0.5);
        backdrop-filter: blur(4px);
        display: flex; align-items: center; justify-content: center;
        z-index: 1000;
    }
    .modal-container {
        background: var(--white); width: 100%; border-radius: 16px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); padding: 24px;
        animation: modalScaleIn 0.2s ease;
    }
    .modal-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
    .modal-header h3 { font-size: 18px; font-weight: 700; color: var(--text-main); }
    .modal-close { background: transparent; border: none; font-size: 18px; color: var(--text-secondary); cursor: pointer; }
    @keyframes modalScaleIn { from { transform: scale(0.95); opacity: 0; } to { transform: scale(1); opacity: 1; } }
</style>

<!-- Modal JavaScript Logic -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        window.openCreateModal = function() {
            document.getElementById('modalTitle').innerText = 'Add New Product';
            document.getElementById('productForm').action = "{{ route('admin.products.store') }}";
            document.getElementById('formMethod').value = 'POST';
            document.getElementById('productName').value = '';
            document.getElementById('productCategory').value = '';
            document.getElementById('productPrice').value = '';
            document.getElementById('productDescription').value = '';
            document.getElementById('modalSubmitBtn').innerText = 'Save Product';
            document.getElementById('productModal').style.display = 'flex';
        };

        window.openEditModal = function(id, name, price, description, categoryId) {
            document.getElementById('modalTitle').innerText = 'Edit Product';

            // Preserve all current filters in the edit URL
            var params = new URLSearchParams();
            var page     = "{{ request('page', 1) }}";
            var search   = "{{ request('search') }}";
            var category = "{{ request('category') }}";

            if (page)     params.set('page', page);
            if (search)   params.set('search', search);
            if (category) params.set('category', category);

            var qs = params.toString();
            document.getElementById('productForm').action = `/admin/products/${id}` + (qs ? '?' + qs : '');

            document.getElementById('formMethod').value = 'PUT';
            document.getElementById('productName').value = name;
            document.getElementById('productCategory').value = categoryId;
            document.getElementById('productPrice').value = price;
            document.getElementById('productDescription').value = (description === 'null' || description === 'undefined') ? '' : description;
            document.getElementById('modalSubmitBtn').innerText = 'Update Product';
            document.getElementById('productModal').style.display = 'flex';
        };

        window.closeModal = function() {
            document.getElementById('productModal').style.display = 'none';
        };

        window.openDeleteModal = function(deleteUrl, productName) {
            document.getElementById('deleteForm').action = deleteUrl;
            document.getElementById('deleteProductName').innerText = `"${productName}"`;
            document.getElementById('deleteModal').style.display = 'flex';
        };

        window.closeDeleteModal = function() {
            document.getElementById('deleteModal').style.display = 'none';
        };

        window.onclick = function(event) {
            let productModal = document.getElementById('productModal');
            let deleteModal = document.getElementById('deleteModal');
            if (event.target === productModal) {
                productModal.style.display = "none";
            }
            if (event.target === deleteModal) {
                deleteModal.style.display = "none";
            }
        }
    });
</script>
@endsection