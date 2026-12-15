@extends('layouts.admin')

@section('header', 'Contact Messages')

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

<div class="admin-card" style="background: #fff; padding: 24px; border-radius: 12px; border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
    
    <!-- Header & Action Buttons -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <h3 style="margin: 0; color: #0D4F3B; font-size: 18px; font-weight: 700;">All Contact Messages</h3>
        
        <!-- Print Action -->
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <button onclick="window.print()" style="background: #4B5563; color: white; padding: 8px 14px; border-radius: 6px; font-size: 13px; font-weight: 500; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-print"></i> Print
            </button>
        </div>
    </div>

    <!-- Success Message Alert -->
    @if(session('success'))
        <div style="background-color: #EAF4F0; color: #0D4F3B; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; font-weight: 600;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filter Form (Month & Year) -->
    <form method="GET" action="{{ route('admin.contacts.index') }}" style="display: flex; gap: 12px; align-items: center; background: #F9FAFB; padding: 16px; border-radius: 8px; border: 1px solid #E5E7EB; margin-bottom: 20px; flex-wrap: wrap;">
        
        <!-- Filter by Month -->
        <div style="display: flex; flex-direction: column; gap: 4px;">
            <label style="font-size: 11px; font-weight: 600; color: #374151; text-transform: uppercase;">Month</label>
            <select name="month" style="padding: 8px 12px; border-radius: 6px; border: 1px solid #D1D5DB; font-size: 13px; background: #fff; min-width: 140px;">
                <option value="">All Months</option>
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                    </option>
                @endfor
            </select>
        </div>

        <!-- Filter by Year -->
        <div style="display: flex; flex-direction: column; gap: 4px;">
            <label style="font-size: 11px; font-weight: 600; color: #374151; text-transform: uppercase;">Year</label>
            <select name="year" style="padding: 8px 12px; border-radius: 6px; border: 1px solid #D1D5DB; font-size: 13px; background: #fff; min-width: 120px;">
                <option value="">All Years</option>
                @php $currentYear = date('Y'); @endphp
                @for ($y = $currentYear; $y >= $currentYear - 3; $y--)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endfor
            </select>
        </div>

        <!-- Filter & Reset Buttons -->
        <div style="display: flex; gap: 8px; align-self: flex-end; margin-top: auto;">
            <button type="submit" style="background: #0D4F3B; color: white; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; border: none; cursor: pointer;">
                Filter
            </button>
            <a href="{{ route('admin.contacts.index') }}" style="background: #E5E7EB; color: #374151; padding: 8px 14px; border-radius: 6px; font-size: 13px; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center;">
                Reset
            </a>
        </div>
    </form>
    
    <!-- Table List -->
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
            <thead>
                <tr style="border-bottom: 2px solid #E5E7EB; color: #6B7280; text-transform: uppercase; font-size: 11px; letter-spacing: 0.05em;">
                    <th style="padding: 12px 10px;">No.</th> <!-- ADDED NUMBER COLUMN -->
                    <th style="padding: 12px 10px;">Sender Name</th>
                    <th style="padding: 12px 10px;">Email</th>
                    <th style="padding: 12px 10px;">Subject</th>
                    <th style="padding: 12px 10px;">Message</th>
                    <th style="padding: 12px 10px;">Date</th>
                    <th style="padding: 12px 10px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contacts as $i => $contact) <!-- ADDED $i => loop -->
                    <tr style="border-bottom: 1px solid #F3F4F6;">
                        <!-- ADDED NUMBER VALUE -->
                        <td style="padding: 14px 10px; color: #6B7280; font-weight: 600;">
                            {{ ($contacts->currentPage() - 1) * $contacts->perPage() + $i + 1 }}
                        </td>
                        <td style="padding: 14px 10px; font-weight: 600; color: #1F2937;">{{ $contact->name }}</td>
                        <td style="padding: 14px 10px; color: #4B5563;">{{ $contact->email }}</td>
                        <td style="padding: 14px 10px; color: #0D4F3B; font-weight: 500;">{{ $contact->subject }}</td>
                        <td style="padding: 14px 10px; color: #6B7280; max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $contact->message }}">
                            {{ $contact->message }}
                        </td>
                        <td style="padding: 14px 10px; color: #6B7280; font-size: 13px;">
                            {{ $contact->created_at ? (is_object($contact->created_at) ? $contact->created_at->format('Y-m-d H:i') : date('Y-m-d H:i', strtotime($contact->created_at))) : '-' }}
                        </td>
                        <td style="padding: 14px 10px; text-align: right;">
                            <!-- Delete Form -->
                            @if(Route::has('admin.contacts.destroy'))
                            <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this contact message?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: transparent; border: none; color: #EF4444; cursor: pointer; font-size: 15px;" title="Delete Message">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <!-- CHANGED COLSPAN FROM 6 TO 7 -->
                        <td colspan="7" style="text-align: center; padding: 32px; color: #9CA3AF;">No contact messages found for the selected criteria.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- CUSTOM INLINE PAGINATION -->
    @if(method_exists($contacts, 'links'))
        @if($contacts->hasPages())
        <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid #E5E7EB; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div style="font-size: 13px; color: #6b7280;">
                Showing {{ $contacts->firstItem() }} to {{ $contacts->lastItem() }} of {{ $contacts->total() }} entries
            </div>
            <div class="pagination-wrapper">
                {{-- Previous Page Link --}}
                @if ($contacts->onFirstPage())
                    <span style="padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #9CA3AF; background-color: #F9FAFB; border: 1px solid #E5E7EB; cursor: not-allowed;">&laquo; Previous</span>
                @else
                    <a href="{{ $contacts->previousPageUrl() }}" style="padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #4B5563; background-color: #ffffff; border: 1px solid #E5E7EB; text-decoration: none;">&laquo; Previous</a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($contacts->getUrlRange(1, $contacts->lastPage()) as $page => $url)
                    @if ($page == $contacts->currentPage())
                        <span style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #ffffff; background-color: #A93055; border: 1px solid #A93055; box-shadow: 0 4px 10px rgba(169, 48, 85, 0.2);">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #4B5563; background-color: #ffffff; border: 1px solid #E5E7EB; text-decoration: none;">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($contacts->hasMorePages())
                    <a href="{{ $contacts->nextPageUrl() }}" style="padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #4B5563; background-color: #ffffff; border: 1px solid #E5E7EB; text-decoration: none;">Next &raquo;</a>
                @else
                    <span style="padding: 6px 12px; font-size: 13px; font-weight: 600; border-radius: 8px; color: #9CA3AF; background-color: #F9FAFB; border: 1px solid #E5E7EB; cursor: not-allowed;">Next &raquo;</span>
                @endif
            </div>
        </div>
        @endif
    @endif
    
</div>

<!-- Contact View Modal -->
<div id="contactModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 1000;">
    <div style="background: #ffffff; padding: 24px; border-radius: 12px; width: 100%; max-width: 480px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h3 style="margin-top: 0; color: #1F2937; font-size: 18px; font-weight: 700; border-bottom: 1px solid #E5E7EB; padding-bottom: 10px;">Contact Message Details</h3>
        
        <div style="margin-top: 15px; font-size: 14px; color: #374151;">
            <p style="margin: 0 0 8px 0;"><strong>Sender Name:</strong> <span id="conModalName" style="color: #1F2937; font-weight: 600;"></span></p>
            <p style="margin: 0 0 8px 0;"><strong>Email:</strong> <span id="conModalEmail" style="color: #4B5563;"></span></p>
            <p style="margin: 0 0 8px 0;"><strong>Subject:</strong> <span id="conModalSubject" style="color: #0D4F3B; font-weight: 600;"></span></p>
            <p style="margin: 0 0 8px 0;"><strong>Date:</strong> <span id="conModalDate" style="color: #6B7280; font-size: 13px;"></span></p>
            <div style="margin-top: 12px;">
                <strong style="display: block; margin-bottom: 4px;">Message:</strong>
                <div id="conModalMessage" style="background: #F9FAFB; padding: 12px; border-radius: 6px; border: 1px solid #E5E7EB; color: #1F2937; line-height: 1.5; max-height: 150px; overflow-y: auto;"></div>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 20px;">
            <button type="button" onclick="closeContactModal()" style="background: #0D4F3B; color: #FFFFFF; border: none; padding: 8px 16px; border-radius: 6px; font-weight: 600; cursor: pointer;">Close</button>
        </div>
    </div>
</div>

<script>
    function openContactModal(name, email, subject, message, date) {
        document.getElementById('conModalName').innerText = name;
        document.getElementById('conModalEmail').innerText = email;
        document.getElementById('conModalSubject').innerText = subject;
        document.getElementById('conModalMessage').innerText = message;
        document.getElementById('conModalDate').innerText = date;
        document.getElementById('contactModal').style.display = 'flex';
    }

    function closeContactModal() {
        document.getElementById('contactModal').style.display = 'none';
    }
</script>

@if(request('print'))
<script>
    window.addEventListener('DOMContentLoaded', (event) => {
        window.print();
    });
</script>
@endif
@endsection