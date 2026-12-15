<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ReservationController extends Controller
{
    /**
     * Show Reservation Page
     */
    public function index()
    {
        return view('reservations');
    }

    /**
     * Store Reservation
     */
    public function store(Request $request)
    {
        $today = now('Asia/Phnom_Penh')->toDateString();

        $validated = $request->validate([
            'seating_area'     => 'required|in:outdoor,indoor',
            'date'             => 'required|date|after_or_equal:' . $today,
            'time'             => 'required|string|max:20',
            'party_size'       => 'required|integer|min:1|max:120',
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|max:255',
            'phone'            => 'nullable|string|max:20',
            'reach_on'         => 'required|in:telegram,whatsapp,email',
            'special_requests' => 'nullable|string|max:1000',
        ]);

        $reservation = Reservation::create($validated);

        $adminEmail = 'bongtola618@gmail.com';
        $domainName = $request->getHttpHost();
        $logoUrl    = 'https://res.cloudinary.com/asi1shqr/image/upload/v1789053080/logo.png';

        // 1. Send to Admin
        try {
            Mail::send('emails.reservation', compact('reservation', 'domainName', 'logoUrl'), function ($message) use ($adminEmail, $reservation, $domainName) {
                $message->to($adminEmail)
                        ->subject("New Reservation [{$domainName}] - " . $reservation->name);
            });
        } catch (\Exception $e) {
            Log::error('Reservation Admin Email Error: ' . $e->getMessage());
        }

        // 2. Send to Guest (still sent if the admin email fails)
        try {
            Mail::send('emails.reservation-received', compact('reservation', 'logoUrl'), function ($message) use ($reservation) {
                $message->to($reservation->email)
                        ->subject('Reservation Received - ' . $reservation->reference);
            });
        } catch (\Exception $e) {
            Log::error('Reservation Guest Email Error: ' . $e->getMessage());
        }

        return back()->with('success', '🎉 Your reservation has been submitted successfully! Your reference number is ' . $reservation->reference . '. Please check your email for confirmation.');
    }

    /**
     * Check Reservation Status via AJAX (returns JSON)
     */
    public function checkStatus(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $reservations = Reservation::where('email', $request->email)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'count' => $reservations->count(),
            'reservations' => $reservations->map(function ($res) {
                return [
                    'reference'        => $res->reference,
                    'status'           => $res->status,
                    'date'             => $res->date,
                    'time'             => $res->time,
                    'party_size'       => $res->party_size,
                    'seating_area'     => $res->seating_area,
                    'name'             => $res->name,
                    'special_requests' => $res->special_requests,
                ];
            }),
        ]);
    }
}