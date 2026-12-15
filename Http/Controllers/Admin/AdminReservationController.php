<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Exports\ReservationsExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::query();

        if ($request->filled('month')) {
            $query->whereMonth('date', $request->month);
        }

        if ($request->filled('year')) {
            $query->whereYear('date', $request->year);
        }

        $reservations = $query
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        return view('admin.reservations.index', compact('reservations'));
    }

    public function exportExcel(Request $request)
    {
        $fileName = 'reservations_' . date('Y-m-d_H-i-s') . '.xlsx';
        return Excel::download(new ReservationsExport($request->month, $request->year), $fileName);
    }

    public function exportPdf(Request $request)
    {
        $query = Reservation::query();

        if ($request->filled('month')) {
            $query->whereMonth('date', $request->month);
        }

        if ($request->filled('year')) {
            $query->whereYear('date', $request->year);
        }

        $reservations = $query->latest()->get();

        $monthName = $request->filled('month') ? date('F', mktime(0, 0, 0, $request->month, 1)) : 'All Months';
        $yearName = $request->filled('year') ? $request->year : 'All Years';

        $pdf = Pdf::loadView('admin.reservations.pdf', [
            'reservations' => $reservations,
            'monthName' => $monthName,
            'yearName' => $yearName,
            'total' => $reservations->count(),
            'generatedAt' => date('Y-m-d H:i:s'),
        ])->setPaper('a4', 'landscape');

        $fileName = 'reservations_' . date('Y-m-d_H-i-s') . '.pdf';

        return $pdf->download($fileName);
    }
}