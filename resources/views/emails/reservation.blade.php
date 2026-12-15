<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Reservation</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f1;">
<div style="padding:24px 12px;font-family:Arial,sans-serif;color:#10231e;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:10px;">
        <tr>
            <td style="background:#0c3a2b;padding:20px;text-align:center;border-radius:10px 10px 0 0;">
                <img src="{{ $logoUrl }}" alt="AURA" width="120" style="display:block;margin:0 auto;">
                <div style="color:#ffffff;font-size:18px;margin-top:10px;">New Reservation #{{ $reservation->id }}</div>
            </td>
        </tr>
        <tr>
            <td style="padding:20px;">
                <table width="100%" cellpadding="8" cellspacing="0" style="font-size:14px;">
                    @foreach([
                        'Name'         => $reservation->name,
                        'Date'         => \Carbon\Carbon::parse($reservation->date)->format('D, d M Y'),
                        'Time'         => $reservation->time,
                        'Guests'       => $reservation->party_size,
                        'Seating area' => ucfirst($reservation->seating_area ?: '-'),
                        'Phone'        => $reservation->phone ?: '-',
                        'Email'        => $reservation->email,
                        'Reach on'     => ['telegram' => 'Telegram', 'whatsapp' => 'WhatsApp', 'email' => 'Email'][$reservation->reach_on] ?? '-',
                        'Message'      => $reservation->special_requests ?: '-',
                    ] as $label => $value)
                        <tr>
                            <td width="35%" valign="top" style="color:#6b776f;border-bottom:1px solid #eeeeee;">{{ $label }}</td>
                            <td style="font-weight:bold;border-bottom:1px solid #eeeeee;word-break:break-word;">{{ $value }}</td>
                        </tr>
                    @endforeach
                </table>
                <p style="font-size:12px;color:#8a958f;margin:16px 0 0;">Sent from {{ $domainName }}</p>
            </td>
        </tr>
    </table>
</div>
</body>
</html>