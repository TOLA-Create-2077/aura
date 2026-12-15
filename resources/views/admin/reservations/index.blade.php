@extends('layouts.admin')

@section('header', 'Table Reservations')

@section('content')

<style>
    .pagination-wrapper {
        display: flex;
        gap: 4px;
        align-items: center;
        flex-wrap: wrap;
    }
    .pagination-wrapper a,
    .pagination-wrapper span {
        transition: all 0.2s ease;
    }
    .pagination-wrapper a:hover {
        background-color: #FDF2F7 !important;
        border-color: #A93055 !important;
        color: #A93055 !important;
    }
</style>

<!-- 🟢 SUCCESS ALERT NOTIFICATION -->
@if(session('success'))
<div id="successAlert" style="background: linear-gradient(135deg, #D1FAE5 0%, #A7F3D0 100%); border: 1px solid #10B981; color: #065F46; padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; font-size: 14px; font-weight: 600; box-shadow: 0 4px 6px -1px rgba(16,185,129,0.15);">
    <div style="display: flex; align-items: center; gap: 12px;">
        <div style="background: #10B981; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i class="fa-solid fa-check" style="font-size: 14px;"></i>
        </div>
        <span>{{ session('success') }}</span>
    </div>
    <button type="button" onclick="document.getElementById('successAlert').style.display='none'" style="background: transparent; border: none; color: #065F46; cursor: pointer; font-size: 18px;">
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
    }, 5000);
</script>
@endif

<!-- 🟢 ERROR ALERT NOTIFICATION -->
@if(session('error'))
<div id="errorAlert" style="background: linear-gradient(135deg, #FEE2E2 0%, #FECACA 100%); border: 1px solid #EF4444; color: #991B1B; padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; font-size: 14px; font-weight: 600; box-shadow: 0 4px 6px -1px rgba(239,68,68,0.15);">
    <div style="display: flex; align-items: center; gap: 12px;">
        <div style="background: #EF4444; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i class="fa-solid fa-exclamation" style="font-size: 14px;"></i>
        </div>
        <span>{{ session('error') }}</span>
    </div>
    <button type="button" onclick="document.getElementById('errorAlert').style.display='none'" style="background: transparent; border: none; color: #991B1B; cursor: pointer; font-size: 18px;">
        <i class="fa-solid fa-xmark"></i>
    </button>
</div>
@endif

<!-- PAGE HEADER -->
<div class="page-header-row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
    <div class="page-header-titles">
        <h2>All Reservations</h2>
        <p style="color: var(--text-secondary); font-size: 14px; margin-top: 4px;">Manage all table reservations</p>
    </div>
    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <a href="{{ route('admin.reservations.export.excel', request()->all()) }}" style="background: #10B981; color: white; padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-file-excel"></i> Export Excel
        </a>
        <a href="{{ route('admin.reservations.export.pdf', request()->all()) }}" style="background: #EF4444; color: white; padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-file-pdf"></i> Export PDF
        </a>
        <button onclick="window.print()" style="background: #4B5563; color: white; padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-print"></i> Print
        </button>
    </div>
</div>

<!-- FILTER FORM -->
<form method="GET" action="{{ route('admin.reservations.index') }}" style="display: flex; gap: 12px; align-items: flex-end; background: #F9FAFB; padding: 16px; border-radius: 12px; border: 1px solid #E5E7EB; margin-bottom: 20px; flex-wrap: wrap;">
    <div style="display: flex; flex-direction: column; gap: 4px;">
        <label style="font-size: 11px; font-weight: 600; color: #374151; text-transform: uppercase;">Month</label>
        <select name="month" style="padding: 8px 12px; border-radius: 8px; border: 1px solid #D1D5DB; font-size: 13px; background: #fff; min-width: 140px;">
            <option value="">All Months</option>
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                </option>
            @endfor
        </select>
    </div>
    <div style="display: flex; flex-direction: column; gap: 4px;">
        <label style="font-size: 11px; font-weight: 600; color: #374151; text-transform: uppercase;">Year</label>
        <select name="year" style="padding: 8px 12px; border-radius: 8px; border: 1px solid #D1D5DB; font-size: 13px; background: #fff; min-width: 120px;">
            <option value="">All Years</option>
            @php $currentYear = date('Y'); @endphp
            @for ($y = $currentYear; $y >= $currentYear - 3; $y--)
                <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
    </div>
    <div style="display: flex; flex-direction: column; gap: 4px;">
        <label style="font-size: 11px; font-weight: 600; color: #374151; text-transform: uppercase;">Status</label>
        <select name="status" style="padding: 8px 12px; border-radius: 8px; border: 1px solid #D1D5DB; font-size: 13px; background: #fff; min-width: 140px;">
            <option value="">All Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
    </div>
    <div style="display: flex; gap: 8px;">
        <button type="submit" style="background: #0D4F3B; color: white; padding: 10px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; border: none; cursor: pointer;">
            <i class="fa-solid fa-filter"></i> Filter
        </button>
        <a href="{{ route('admin.reservations.index') }}" style="background: #E5E7EB; color: #374151; padding: 10px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center;">
            Reset
        </a>
    </div>
</form>

<!-- MANAGEMENT CARD -->
<div class="management-card" style="background: #fff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); overflow: hidden;">
    <div class="table-container">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #FCFAF8; border-bottom: 1px solid #F1E5E9; color: #555; font-size: 13px;">
                    <th style="padding: 16px;">No.</th> <!-- ADDED NUMBER COLUMN -->
                    <th style="padding: 16px;">Reference</th>
                    <th style="padding: 16px;">Guest Name</th>
                    <th style="padding: 16px;">Email</th>
                    <th style="padding: 16px;">Phone</th>
                    <th style="padding: 16px;">Created At</th>
                    <th style="padding: 16px;">Date & Time</th>
                    <th style="padding: 16px;">Party</th>
                    <th style="padding: 16px;">Status</th>
                    <th style="padding: 16px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- ADDED $i => loop -->
                @forelse($reservations as $i => $res)
                <tr style="border-bottom: 1px solid #F1E5E9; font-size: 14px;">
                    <!-- ADDED NUMBER VALUE -->
                    <td style="padding: 16px; color: #6B7280; font-weight: 600;">
                        {{ ($reservations->currentPage() - 1) * $reservations->perPage() + $i + 1 }}
                    </td>
                    <td style="padding: 16px; font-weight: 600; color: #0D4F3B;">{{ $res->reference }}</td>
                    <td style="padding: 16px; font-weight: 600; color: #1F2937;">{{ $res->name }}</td>
                    <td style="padding: 16px; color: #4B5563; font-size: 13px;">{{ $res->email }}</td>
                    <td style="padding: 16px; color: #4B5563; font-size: 13px;">{{ $res->phone ?? 'N/A' }}</td>
                    <td style="padding: 16px; color: #6B7280; font-size: 12px; white-space: nowrap;">
                        {{ $res->created_at ? $res->created_at->format('M d, Y H:i') : '-' }}
                    </td>
                    <td style="padding: 16px; color: #0D4F3B; font-weight: 500; white-space: nowrap;">
                        {{ $res->date }}<br><small style="color: #6B7280; font-weight: 400;">{{ $res->time }}</small>
                    </td>
                    <td style="padding: 16px;">
                        <span style="background: #EAF4F0; color: #0D4F3B; padding: 4px 10px; border-radius: 6px; font-weight: 600; font-size: 12px; display: inline-block;">{{ $res->party_size }} Guests</span>
                    </td>
                    <td style="padding: 16px;">
                        <span style="padding: 4px 10px; border-radius: 6px; font-weight: 600; font-size: 11px;
                            {{ $res->status === 'confirmed' ? 'background: #D1FAE5; color: #065F46;' : ($res->status === 'cancelled' ? 'background: #FEE2E2; color: #991B1B;' : 'background: #FEF3C7; color: #92400E;') }}">
                            {{ ucfirst($res->status) }}
                        </span>
                    </td>
                    <td style="padding: 16px; text-align: right;">
                        @if($res->status === 'pending')
                            <div style="display: inline-flex; gap: 8px; justify-content: flex-end;">
                                <button type="button" style="background:#10B981; color:white; border:none; cursor:pointer; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;"
                                        onclick="openConfirmModal({{ $res->id }}, '{{ $res->reference }}', '{{ addslashes($res->name) }}')">
                                    <i class="fa-solid fa-check"></i> Confirm
                                </button>
                                <button type="button" style="background:#EF4444; color:white; border:none; cursor:pointer; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;"
                                        onclick="openCancelModal({{ $res->id }}, '{{ $res->reference }}', '{{ addslashes($res->name) }}')">
                                    <i class="fa-solid fa-xmark"></i> Cancel
                                </button>
                            </div>
                        @else
                            <span style="color: #9CA3AF; font-size: 12px;">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <!-- CHANGED COLSPAN FROM 9 TO 10 -->
                    <td colspan="10" style="padding: 40px; text-align: center; color: #777;">
                        <div style="font-size: 32px; color: #d1d5db; margin-bottom: 10px;"><i class="fa-solid fa-calendar-xmark"></i></div>
                        <h3 style="font-size: 16px; font-weight: 600; color: #1F2937; margin-bottom: 4px;">No reservations found</h3>
                        <p style="font-size: 13px; color: #6b7280;">There are currently no reservations matching your criteria.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- CUSTOM INLINE PAGINATION (OLD STYLE RESTORED) -->
    @if($reservations->hasPages())
    <div style="padding: 16px 20px; border-top: 1px solid #F1E5E9; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div style="font-size: 13px; color: #6b7280;">
            Showing {{ $reservations->firstItem() }} to {{ $reservations->lastItem() }} of {{ $reservations->total() }} entries
        </div>
        <div class="pagination-wrapper">
            {{-- Previous Page Link --}}
            @if ($reservations->onFirstPage())
                <span style="padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #9CA3AF; background-color: #F9FAFB; border: 1px solid #E5E7EB; cursor: not-allowed;">&laquo; Previous</span>
            @else
                <a href="{{ $reservations->previousPageUrl() }}" style="padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #4B5563; background-color: #ffffff; border: 1px solid #E5E7EB; text-decoration: none;">&laquo; Previous</a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($reservations->getUrlRange(1, $reservations->lastPage()) as $page => $url)
                @if ($page == $reservations->currentPage())
                    <span style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #ffffff; background-color: #A93055; border: 1px solid #A93055; box-shadow: 0 4px 10px rgba(169, 48, 85, 0.2);">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #4B5563; background-color: #ffffff; border: 1px solid #E5E7EB; text-decoration: none;">{{ $page }}</a>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($reservations->hasMorePages())
                <a href="{{ $reservations->nextPageUrl() }}" style="padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #4B5563; background-color: #ffffff; border: 1px solid #E5E7EB; text-decoration: none;">Next &raquo;</a>
            @else
                <span style="padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #9CA3AF; background-color: #F9FAFB; border: 1px solid #E5E7EB; cursor: not-allowed;">Next &raquo;</span>
            @endif
        </div>
    </div>
    @endif
</div>

<!-- CONFIRM MODAL -->
<div class="aura-modal-overlay" id="confirmReservationModal">
    <div class="aura-modal-box" style="max-width: 450px;">
        <div class="aura-modal-header" style="background: #DEF7EC; border-bottom: 1px solid #A7F3D0;">
            <h3 style="color: #065F46; display: flex; align-items: center; gap: 8px; margin: 0;">
                <i class="fa-solid fa-circle-check"></i> Confirm Reservation
            </h3>
            <button type="button" class="aura-modal-close" onclick="closeModal('confirmReservationModal')" style="color: #065F46;">&times;</button>
        </div>
        <div class="aura-modal-body" style="padding: 24px;">
            <p style="color: #374151; font-size: 14px; margin: 0 0 16px 0;">
                Are you sure you want to confirm this reservation?
            </p>
            <div style="background: #F9FAFB; border-radius: 10px; padding: 14px 16px; border-left: 4px solid #10B981;">
                <p style="color: #6B7280; font-size: 11px; margin: 0 0 4px 0; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Reference</p>
                <p id="confirmReference" style="color: #0D4F3B; font-size: 18px; font-weight: 700; margin: 0 0 12px 0;"></p>
                <p style="color: #6B7280; font-size: 11px; margin: 0 0 4px 0; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Guest Name</p>
                <p id="confirmName" style="color: #1F2937; font-size: 14px; font-weight: 600; margin: 0;"></p>
            </div>
            <p style="color: #6B7280; font-size: 12px; margin: 16px 0 0 0;">
                <i class="fa-solid fa-envelope"></i> A confirmation email will be sent to the guest.
            </p>
        </div>
        <div class="aura-modal-footer" style="gap: 10px;">
            <button type="button" class="aura-btn-cancel" onclick="closeModal('confirmReservationModal')">Cancel</button>
            <form id="confirmReservationForm" method="POST" style="display:inline-block;">
                @csrf
                <button type="submit" class="aura-btn-submit" style="background: #10B981;">
                    <i class="fa-solid fa-check"></i> Yes, Confirm
                </button>
            </form>
        </div>
    </div>
</div>

<!-- CANCEL MODAL -->
<div class="aura-modal-overlay" id="cancelReservationModal">
    <div class="aura-modal-box" style="max-width: 450px;">
        <div class="aura-modal-header" style="background: #FEE2E2; border-bottom: 1px solid #FCA5A5;">
            <h3 style="color: #991B1B; display: flex; align-items: center; gap: 8px; margin: 0;">
                <i class="fa-solid fa-circle-xmark"></i> Cancel Reservation
            </h3>
            <button type="button" class="aura-modal-close" onclick="closeModal('cancelReservationModal')" style="color: #991B1B;">&times;</button>
        </div>
        <div class="aura-modal-body" style="padding: 24px;">
            <p style="color: #374151; font-size: 14px; margin: 0 0 16px 0;">
                Are you sure you want to cancel this reservation?
            </p>
            <div style="background: #FEF2F2; border-radius: 10px; padding: 14px 16px; border-left: 4px solid #EF4444;">
                <p style="color: #6B7280; font-size: 11px; margin: 0 0 4px 0; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Reference</p>
                <p id="cancelReference" style="color: #991B1B; font-size: 18px; font-weight: 700; margin: 0 0 12px 0;"></p>
                <p style="color: #6B7280; font-size: 11px; margin: 0 0 4px 0; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Guest Name</p>
                <p id="cancelName" style="color: #1F2937; font-size: 14px; font-weight: 600; margin: 0;"></p>
            </div>
            <p style="color: #EF4444; font-size: 12px; margin: 16px 0 0 0;">
                <i class="fa-solid fa-triangle-exclamation"></i> This action cannot be undone!
            </p>
        </div>
        <div class="aura-modal-footer" style="gap: 10px;">
            <button type="button" class="aura-btn-cancel" onclick="closeModal('cancelReservationModal')">Close</button>
            <form id="cancelReservationForm" method="POST" style="display:inline-block;">
                @csrf
                <button type="submit" class="aura-btn-submit" style="background: #EF4444;">
                    <i class="fa-solid fa-xmark"></i> Yes, Cancel
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function openConfirmModal(id, reference, name) {
        document.getElementById('confirmReference').textContent = reference;
        document.getElementById('confirmName').textContent = name;
        document.getElementById('confirmReservationForm').action = "/admin/reservations/" + id + "/confirm";
        document.getElementById('confirmReservationModal').classList.add('active');
    }

    function openCancelModal(id, reference, name) {
        document.getElementById('cancelReference').textContent = reference;
        document.getElementById('cancelName').textContent = name;
        document.getElementById('cancelReservationForm').action = "/admin/reservations/" + id + "/cancel";
        document.getElementById('cancelReservationModal').classList.add('active');
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('active');
    }

    // Close modals on clicking outside overlay
    window.addEventListener('click', function(event) {
        ['confirmReservationModal', 'cancelReservationModal'].forEach(modalId => {
            let modal = document.getElementById(modalId);
            if (event.target === modal) {
                closeModal(modalId);
            }
        });
    });
</script>

@endsection