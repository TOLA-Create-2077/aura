@extends('layouts.admin')

@section('header', 'Manage Categories')

@section('content')

<!-- SUCCESS ALERT NOTIFICATION -->
@if(session('success'))
    <div id="successAlert" style="background: #DEF7EC; border: 1px solid #357A38; color: #03543F; padding: 12px 16px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; font-size: 14px; font-weight: 500; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-circle-check" style="font-size: 16px; color: #059669;"></i>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" onclick="document.getElementById('successAlert').style.display='none'" style="background: transparent; border: none; color: #03543F; cursor: pointer; font-size: 16px;">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <script>
        setTimeout(function() {
            let alert = document.getElementById('successAlert');
            if (alert) {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        }, 4000);
    </script>
@endif

<div class="page-header-row">
    <div class="page-header-titles">
        <h2>Menu Categories</h2>
        <p>Organize and manage your restaurant food categories</p>
    </div>
    <button type="button" class="btn-primary" onclick="openCreateModal()">
        <i class="fa-solid fa-plus"></i> Add Category
    </button>
</div>

<div class="management-card">
    <div class="table-container">
        <table class="modern-table">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Category Name</th>
                    <th>Slug</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td style="font-weight: 600; color: var(--text-secondary);">#{{ $category->id }}</td>
                    <td style="font-weight: 700;">{{ $category->name }}</td>
                    <td style="color: var(--text-secondary);">{{ $category->slug ?? '-' }}</td>
                    <td>
                        <div class="action-btns" style="justify-content: flex-end;">
                            <button type="button" class="btn-icon btn-edit" title="Edit" 
                                onclick="openEditModal('{{ $category->id }}', '{{ addslashes($category->name) }}')">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            
                            <button type="button" class="btn-icon btn-delete" title="Delete" 
                                onclick="openDeleteModal('{{ route('admin.categories.destroy', $category->id) }}', '{{ addslashes($category->name) }}')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fa-solid fa-folder-open"></i></div>
                            <h3 class="empty-title">No categories found</h3>
                            <p class="empty-desc">There are currently no categories available in the menu.</p>
                            <button type="button" class="btn-primary" onclick="openCreateModal()">
                                <i class="fa-solid fa-plus"></i> Add Category
                            </button>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- CREATE/EDIT MODAL POPUP -->
<div id="categoryModal" class="modal-overlay" style="display: none;">
    <div class="modal-container" style="max-width: 450px;">
        <div class="modal-header">
            <h3 id="modalTitle">Add New Category</h3>
            <button type="button" class="modal-close" onclick="closeModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="categoryForm" method="POST" action="">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="form-group" style="margin-bottom: 24px;">
                <label class="form-label" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-main); margin-bottom: 6px;">Category Name</label>
                <input type="text" name="name" id="categoryName" required class="form-input" placeholder="e.g. Appetizers"
                    style="width: 100%; padding: 10px 12px; font-size: 14px; border: 1px solid var(--border-color); border-radius: 10px; outline: none;">
            </div>

            <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="btn-secondary" onclick="closeModal()" 
                    style="padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; background: #FFFFFF; color: #374151; border: 1px solid #D1D5DB; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" class="btn-primary" id="modalSubmitBtn">
                    Save Category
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
        <h3 style="font-size: 18px; font-weight: 700; color: var(--text-main); margin-bottom: 8px;">Delete Category</h3>
        <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 24px;">
            Are you sure you want to delete <span id="deleteCategoryName" style="font-weight: 600; color: var(--text-main);"></span>? This action cannot be undone.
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
            document.getElementById('modalTitle').innerText = 'Add New Category';
            document.getElementById('categoryForm').action = "{{ route('admin.categories.store') }}";
            document.getElementById('formMethod').value = 'POST';
            document.getElementById('categoryName').value = '';
            document.getElementById('modalSubmitBtn').innerText = 'Save Category';
            document.getElementById('categoryModal').style.display = 'flex';
        };

        window.openEditModal = function(id, name) {
            document.getElementById('modalTitle').innerText = 'Edit Category';
            document.getElementById('categoryForm').action = `/admin/categories/${id}`;
            document.getElementById('formMethod').value = 'PUT';
            document.getElementById('categoryName').value = name;
            document.getElementById('modalSubmitBtn').innerText = 'Update Category';
            document.getElementById('categoryModal').style.display = 'flex';
        };

        window.closeModal = function() {
            document.getElementById('categoryModal').style.display = 'none';
        };

        window.openDeleteModal = function(deleteUrl, categoryName) {
            document.getElementById('deleteForm').action = deleteUrl;
            document.getElementById('deleteCategoryName').innerText = `"${categoryName}"`;
            document.getElementById('deleteModal').style.display = 'flex';
        };

        window.closeDeleteModal = function() {
            document.getElementById('deleteModal').style.display = 'none';
        };

        // Close modal when clicking outside the container box
        window.onclick = function(event) {
            let categoryModal = document.getElementById('categoryModal');
            let deleteModal = document.getElementById('deleteModal');
            if (event.target === categoryModal) {
                categoryModal.style.display = "none";
            }
            if (event.target === deleteModal) {
                deleteModal.style.display = "none";
            }
        }
    });
</script>
@endsection