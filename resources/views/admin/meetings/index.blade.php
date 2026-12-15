@extends('layouts.admin')

@section('header', 'Manage Meetings & Events')

@section('content')
<style>
    /* --- Custom Component Overrides --- */
    .pagination-wrapper {
        display: flex;
        gap: 4px;
        align-items: center;
    }
</style>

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

<div class="page-header-row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div class="page-header-titles">
        <h2>Meetings & Events List</h2>
        <p style="color: var(--text-secondary); font-size: 14px; margin-top: 4px;">Manage your conference, meeting, and event gallery images</p>
    </div>
    <button type="button" class="aura-btn-submit btn-primary" onclick="openModal('addMeetingModal')" style="padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; background: #A93055; color: #fff; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
        <i class="fa-solid fa-plus"></i> Add New Image
    </button>
</div>

<!-- Meetings Table -->
<div style="background: #fff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); overflow: hidden;">
    <div class="table-container">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #FCFAF8; border-bottom: 1px solid #F1E5E9; color: #555; font-size: 13px;">
                    <th style="padding: 16px;">Image</th>
                    <th style="padding: 16px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($meetings as $meeting)
                <tr style="border-bottom: 1px solid #F1E5E9; font-size: 14px;">
                    <td style="padding: 16px;">
                        <img src="{{ $meeting->image_url }}" alt="Meeting Image" style="width: 80px; height: 60px; object-fit: cover; border-radius: 8px;">
                    </td>
                    <td style="padding: 16px; text-align: right;">
                        <div class="action-btns" style="display: inline-flex; gap: 8px; justify-content: flex-end;">
                            <!-- Edit Trigger Button -->
                            <button type="button" style="background:none; border:none; color: #A93055; cursor:pointer; padding: 6px;" title="Edit" onclick="openEditModal({{ json_encode($meeting) }})">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <!-- Delete Modal Trigger Button -->
                            <button type="button" style="background:none; border:none; color: #C5221F; cursor:pointer; padding: 6px;" title="Delete" onclick="openDeleteModal('{{ route('admin.meetings.destroy', [$meeting->id, 'page' => request('page', 1)]) }}')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" style="padding: 40px; text-align: center; color: #777;">
                        <div style="font-size: 32px; color: #d1d5db; margin-bottom: 10px;"><i class="fa-solid fa-calendar-days"></i></div>
                        <h3 style="font-size: 16px; font-weight: 600; color: var(--text-main); margin-bottom: 4px;">No meetings or events found</h3>
                        <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 16px;">There are currently no meeting or event images added to the system.</p>
                        <button type="button" class="aura-btn-submit" onclick="openModal('addMeetingModal')" style="padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; background: #A93055; color: #fff; border: none; cursor: pointer;">
                            <i class="fa-solid fa-plus"></i> Add New Image
                        </button>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- CUSTOM INLINE PAGINATION CONTAINER -->
    @if($meetings->hasPages())
        <div style="padding: 16px 20px; border-top: 1px solid #F1E5E9; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div style="font-size: 13px; color: #6b7280;">
                Showing {{ $meetings->firstItem() }} to {{ $meetings->lastItem() }} of {{ $meetings->total() }} entries
            </div>
            
            <div class="pagination-wrapper">
                {{-- Previous Page Link --}}
                @if ($meetings->onFirstPage())
                    <span style="padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #9CA3AF; background-color: #F9FAFB; border: 1px solid #E5E7EB; cursor: not-allowed;">&laquo; Previous</span>
                @else
                    <a href="{{ $meetings->previousPageUrl() }}" style="padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #4B5563; background-color: #ffffff; border: 1px solid #E5E7EB; text-decoration: none; transition: all 0.2s ease;">&laquo; Previous</a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($meetings->getUrlRange(1, $meetings->lastPage()) as $page => $url)
                    @if ($page == $meetings->currentPage())
                        <span style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #ffffff; background-color: #A93055; border-color: #A93055; box-shadow: 0 4px 10px rgba(169, 48, 85, 0.2);">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #4B5563; background-color: #ffffff; border: 1px solid #E5E7EB; text-decoration: none; transition: all 0.2s ease;">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($meetings->hasMorePages())
                    <a href="{{ $meetings->nextPageUrl() }}" style="padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #4B5563; background-color: #ffffff; border: 1px solid #E5E7EB; text-decoration: none; transition: all 0.2s ease;">Next &raquo;</a>
                @else
                    <span style="padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #9CA3AF; background-color: #F9FAFB; border: 1px solid #E5E7EB; cursor: not-allowed;">Next &raquo;</span>
                @endif
            </div>
        </div>
    @endif
</div>

<!-- ================= ADD MODAL ================= -->
<div class="aura-modal-overlay" id="addMeetingModal">
    <div class="aura-modal-box">
        <div class="aura-modal-header">
            <h3>Add New Image</h3>
            <button type="button" class="aura-modal-close" onclick="closeModal('addMeetingModal')">&times;</button>
        </div>
        <form action="{{ route('admin.meetings.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="page" value="{{ request('page', 1) }}">
            <div class="aura-modal-body">
                <div class="aura-form-group">
                    <label>Choose Image File (Up to 10MB)</label>
                    <input type="file" name="image" class="aura-form-control" accept="image/*" required style="width: 100%; margin-top: 6px;">
                </div>
            </div>
            <div class="aura-modal-footer">
                <button type="button" class="aura-btn-cancel" onclick="closeModal('addMeetingModal')">Cancel</button>
                <button type="submit" class="aura-btn-submit">Upload Image</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= EDIT MODAL ================= -->
<div class="aura-modal-overlay" id="editMeetingModal">
    <div class="aura-modal-box">
        <div class="aura-modal-header">
            <h3>Edit Image</h3>
            <button type="button" class="aura-modal-close" onclick="closeModal('editMeetingModal')">&times;</button>
        </div>
        <form id="editMeetingForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="page" value="{{ request('page', 1) }}">
            <div class="aura-modal-body">
                <div class="aura-form-group">
                    <label>Choose New Image File (Optional)</label>
                    <input type="file" name="image" class="aura-form-control" accept="image/*" style="width: 100%; margin-top: 6px;">
                    <small style="color: #777; font-size: 11px; display: block; margin-top: 4px;">Leave empty to keep the current image.</small>
                </div>
            </div>
            <div class="aura-modal-footer">
                <button type="button" class="aura-btn-cancel" onclick="closeModal('editMeetingModal')">Cancel</button>
                <button type="submit" class="aura-btn-submit">Update Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= DELETE CONFIRMATION MODAL ================= -->
<div class="aura-modal-overlay" id="deleteMeetingModal">
    <div class="aura-modal-box" style="max-width: 400px; text-align: center;">
        <div class="aura-modal-header" style="justify-content: center; border-bottom: none;">
            <h3 style="color: #C5221F;"><i class="fa-solid fa-triangle-exclamation"></i> Confirm Deletion</h3>
        </div>
        <div class="aura-modal-body">
            <p style="color: #555; font-size: 14px;">Are you sure you want to delete this item? This will also permanently remove the image from Cloudinary.</p>
        </div>
        <div class="aura-modal-footer" style="justify-content: center; gap: 10px;">
            <button type="button" class="aura-btn-cancel" onclick="closeModal('deleteMeetingModal')">Cancel</button>
            <form id="deleteMeetingForm" method="POST" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="aura-btn-submit" style="background-color: #C5221F;">Yes, Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
    function openEditModal(meeting) {
        let currentPage = "{{ request('page', 1) }}";
        document.getElementById('editMeetingForm').action = "/admin/meetings/" + meeting.id + "?page=" + currentPage;
        document.getElementById('editMeetingModal').classList.add('active');
    }

    function openDeleteModal(deleteUrl) {
        document.getElementById('deleteMeetingForm').action = deleteUrl;
        document.getElementById('deleteMeetingModal').classList.add('active');
    }

    function openModal(modalId) {
        document.getElementById(modalId).classList.add('active');
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('active');
    }

    // Close modals when clicking outside the modal box
    window.addEventListener('click', function(event) {
        ['addMeetingModal', 'editMeetingModal', 'deleteMeetingModal'].forEach(modalId => {
            let modal = document.getElementById(modalId);
            if (event.target === modal) {
                closeModal(modalId);
            }
        });
    });
</script>
@endsection