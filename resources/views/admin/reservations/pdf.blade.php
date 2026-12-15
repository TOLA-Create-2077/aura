<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reservation Report</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1F2937;
            font-size: 11px;
            margin: 0;
            padding: 20px;
        }
        .header {
            margin-bottom: 20px;
            border-bottom: 2px solid #0D4F3B;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            color: #0D4F3B;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 4px 0 0;
            color: #6B7280;
            font-size: 12px;
        }
        .filter-box {
            background-color: #EAF4F0;
            border: 1px solid #E5E7EB;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .filter-box table {
            width: 100%;
            border: none;
        }
        .filter-box td {
            border: none;
            padding: 2px 0;
            font-size: 11px;
            color: #1F2937;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.data-table th {
            background-color: #0D4F3B;
            color: #FFFFFF;
            text-align: left;
            padding: 8px 10px;
            font-size: 10px;
            text-transform: uppercase;
            border: 1px solid #0D4F3B;
        }
        table.data-table td {
            padding: 8px 10px;
            border: 1px solid #E5E7EB;
            font-size: 11px;
            color: #1F2937;
        }
        table.data-table tr:nth-child(even) {
            background-color: #F9FAFB;
        }
        .empty-state {
            text-align: center;
            padding: 30px;
            color: #6B7280;
            font-style: italic;
            border: 1px solid #E5E7EB;
            background-color: #F9FAFB;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 9px;
            color: #6B7280;
            text-align: right;
            border-top: 1px solid #E5E7EB;
            padding-top: 5px;
        }
        .status-confirmed { color: #065F46; font-weight: 700; }
        .status-cancelled { color: #991B1B; font-weight: 700; }
        .status-pending { color: #92400E; font-weight: 700; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Table Reservations Report</h2>
        <p>Admin Management System</p>
    </div>

    <div class="filter-box">
        <table>
            <tr>
                <td><strong>Report Filter:</strong> {{ $monthName }} | {{ $yearName }} | {{ $statusName ?? 'All Status' }}</td>
                <td style="text-align: right;"><strong>Total Reservations:</strong> {{ $total }}</td>
            </tr>
        </table>
    </div>

    @if($reservations->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Guest Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Party</th>
                    <th>Status</th>
                    <th>Special Requests</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservations as $res)
                <tr>
                    <td>{{ $res->reference ?? 'N/A' }}</td>
                    <td>{{ $res->name }}</td>
                    <td>{{ $res->email }}</td>
                    <td>{{ $res->phone ?? 'N/A' }}</td>
                    <td>{{ $res->date }}</td>
                    <td>{{ $res->time }}</td>
                    <td>{{ $res->party_size }} Guests</td>
                    <td>
                        @if($res->status === 'confirmed')
                            <span class="status-confirmed">Confirmed</span>
                        @elseif($res->status === 'cancelled')
                            <span class="status-cancelled">Cancelled</span>
                        @else
                            <span class="status-pending">Pending</span>
                        @endif
                    </td>
                    <td>{{ $res->special_requests ?? '-' }}</td>
                    <td>{{ $res->created_at ? $res->created_at->format('Y-m-d H:i') : '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            No reservations found.
        </div>
    @endif

    <div class="footer">
        Generated on {{ $generatedAt }}
    </div>

</body>
</html>