<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reservation Cancelled</title>
</head>
<body style="font-family: Arial, sans-serif; background: #FEF2F2; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        
        <div style="background: #0D4F3B; padding: 24px; text-align: center;">
            <img src="{{ $logoUrl }}" alt="AURA" style="height: 40px;">
            <h1 style="color: #fff; margin: 16px 0 0; font-size: 20px;">Reservation Cancelled</h1>
        </div>

        <div style="padding: 24px;">
            <p style="color: #1F2937; font-size: 14px;">Dear {{ $reservation->name }},</p>
            
            <p style="color: #4B5563; font-size: 14px; line-height: 1.6;">
                We regret to inform you that your reservation at AURA Restaurant has been cancelled.
            </p>

            <div style="background: #FEE2E2; border: 1px solid #FCA5A5; border-radius: 8px; padding: 16px; margin: 20px 0; text-align: center;">
                <p style="color: #991B1B; font-size: 12px; margin: 0 0 4px;">REFERENCE NUMBER</p>
                <p style="color: #991B1B; font-size: 24px; font-weight: 700; margin: 0;">{{ $reservation->reference }}</p>
            </div>

            <table style="width: 100%; font-size: 14px; color: #1F2937;">
                <tr><td style="padding: 8px 0;"><strong>Date:</strong></td><td>{{ $reservation->date }}</td></tr>
                <tr><td style="padding: 8px 0;"><strong>Time:</strong></td><td>{{ $reservation->time }}</td></tr>
                <tr><td style="padding: 8px 0;"><strong>Party Size:</strong></td><td>{{ $reservation->party_size }} Guests</td></tr>
                <tr><td style="padding: 8px 0;"><strong>Status:</strong></td><td><span style="background: #FEE2E2; color: #991B1B; padding: 2px 8px; border-radius: 4px; font-size: 12px;">Cancelled</span></td></tr>
            </table>

            <p style="color: #4B5563; font-size: 14px; line-height: 1.6; margin-top: 20px;">
                We apologize for any inconvenience. If you would like to make a new reservation, please visit our website.
            </p>
        </div>

        <div style="background: #F9FAFB; padding: 16px; text-align: center; font-size: 12px; color: #6B7280;">
            <p>© 2026 AURA Restaurant. All rights reserved.</p>
        </div>
    </div>
</body>
</html>