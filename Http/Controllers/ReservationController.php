<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ReservationController extends Controller
{
    // Show Reservation page
    public function index()
    {
        return view('reservations');
    }

    // Save reservation and send email alert
    public function store(Request $request)
    {
        $validated = $request->validate([
            'seating_area'     => 'required|in:outdoor,indoor',
            'date'             => 'required|date',
            'time'             => 'required|string|max:20',
            'party_size'       => 'required|integer|min:1|max:120',
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|max:255',
            'phone'            => 'nullable|string|max:20',
            'reach_on'         => 'required|in:telegram,whatsapp,email',
            'special_requests' => 'nullable|string|max:1000',
        ]);

        // 1. Save to database
        $reservation = Reservation::create($validated);

        // 2. Send email alert to admin
        try {
            $adminEmail = 'bongtola618@gmail.com';
            $domainName = $request->getHttpHost();
            $logoUrl    = 'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/aura-logo.png';

            Mail::send('emails.reservation', compact('reservation', 'domainName', 'logoUrl'), function ($message) use ($adminEmail, $reservation, $domainName) {
                $message->to($adminEmail)
                        ->replyTo($reservation->email, $reservation->name)
                        ->subject("New Reservation #{$reservation->id} [{$domainName}] - {$reservation->name}");
            });
        } catch (\Exception $e) {
            // Don't break the page, but record the error
            Log::error('Reservation email failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Your reservation has been successfully submitted and notification sent!');
    }
}