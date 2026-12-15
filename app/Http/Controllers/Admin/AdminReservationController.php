<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Exports\ReservationsExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;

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

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reservations = $query
            ->latest()
            ->paginate(50)
            ->appends($request->query());

        return view('admin.reservations.index', compact('reservations'));
    }

    public function confirm($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->status = 'confirmed';
        $reservation->save();

        try {
            $logoUrl = 'https://res.cloudinary.com/asi1shqr/image/upload/v1789053080/logo.png';

            Mail::send('emails.reservation-confirmed', compact('reservation', 'logoUrl'), function ($message) use ($reservation) {
                $message->to($reservation->email)
                        ->subject("Reservation Confirmed - " . $reservation->reference);
            });
        } catch (\Exception $e) {
            \Log::error('Confirmation Email Error: ' . $e->getMessage());
        }

        return back()->with('success', 'Reservation ' . $reservation->reference . ' has been confirmed successfully!');
    }

    public function cancel($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->status = 'cancelled';
        $reservation->save();

        try {
            $logoUrl = 'https://res.cloudinary.com/asi1shqr/image/upload/v1789053080/logo.png';

            Mail::send('emails.reservation-cancelled', compact('reservation', 'logoUrl'), function ($message) use ($reservation) {
                $message->to($reservation->email)
                        ->subject("Reservation Cancelled - " . $reservation->reference);
            });
        } catch (\Exception $e) {
            \Log::error('Cancellation Email Error: ' . $e->getMessage());
        }

        return back()->with('success', 'Reservation ' . $reservation->reference . ' has been cancelled successfully!');
    }

    /**
     * 🟢 Confirm by Token (from Email)
     */
    public function confirmByToken($id, $token)
    {
        $reservation = Reservation::findOrFail($id);

        // Verify token
        $expectedToken = md5($reservation->id . $reservation->email . config('app.key'));
        if ($token !== $expectedToken) {
            abort(403, 'Invalid or expired token.');
        }

        $reservation->status = 'confirmed';
        $reservation->save();

        // Send confirmation email to guest
        try {
            $logoUrl = 'https://res.cloudinary.com/asi1shqr/image/upload/v1789053080/logo.png';
            Mail::send('emails.reservation-confirmed', compact('reservation', 'logoUrl'), function ($message) use ($reservation) {
                $message->to($reservation->email)
                        ->subject("Reservation Confirmed - " . $reservation->reference);
            });
        } catch (\Exception $e) {
            \Log::error('Confirmation Email Error: ' . $e->getMessage());
        }

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Reservation ' . $reservation->reference . ' confirmed successfully!');
    }

    /**
     * 🟢 Cancel by Token (from Email)
     */
    public function cancelByToken($id, $token)
    {
        $reservation = Reservation::findOrFail($id);

        // Verify token
        $expectedToken = md5($reservation->id . $reservation->email . config('app.key'));
        if ($token !== $expectedToken) {
            abort(403, 'Invalid or expired token.');
        }

        $reservation->status = 'cancelled';
        $reservation->save();

        // Send cancellation email to guest
        try {
            $logoUrl = 'https://res.cloudinary.com/asi1shqr/image/upload/v1789053080/logo.png';
            Mail::send('emails.reservation-cancelled', compact('reservation', 'logoUrl'), function ($message) use ($reservation) {
                $message->to($reservation->email)
                        ->subject("Reservation Cancelled - " . $reservation->reference);
            });
        } catch (\Exception $e) {
            \Log::error('Cancellation Email Error: ' . $e->getMessage());
        }

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Reservation ' . $reservation->reference . ' cancelled successfully!');
    }

    /**
     * 🟢 Export Excel (with Month, Year, Status filters)
     */
    public function exportExcel(Request $request)
    {
        $fileName = 'reservations_' . date('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(
            new ReservationsExport($request->month, $request->year, $request->status),
            $fileName
        );
    }

    /**
     * 🟢 Export PDF (with Month, Year, Status filters)
     */
    public function exportPdf(Request $request)
    {
        $query = Reservation::query();

        if ($request->filled('month')) {
            $query->whereMonth('date', $request->month);
        }

        if ($request->filled('year')) {
            $query->whereYear('date', $request->year);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reservations = $query->latest()->get();

        $monthName = $request->filled('month') ? date('F', mktime(0, 0, 0, $request->month, 1)) : 'All Months';
        $yearName = $request->filled('year') ? $request->year : 'All Years';
        $statusName = $request->filled('status') ? ucfirst($request->status) : 'All Status';

        $pdf = Pdf::loadView('admin.reservations.pdf', [
            'reservations' => $reservations,
            'monthName' => $monthName,
            'yearName' => $yearName,
            'statusName' => $statusName,
            'total' => $reservations->count(),
            'generatedAt' => date('Y-m-d H:i:s'),
        ])->setPaper('a4', 'landscape');

        $fileName = 'reservations_' . date('Y-m-d_H-i-s') . '.pdf';

        return $pdf->download($fileName);
    }
}