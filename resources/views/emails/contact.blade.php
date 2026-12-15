<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Aura Notification</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F4F8F6; font-family: Arial, Helvetica, sans-serif; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed; background-color: #F4F8F6; padding: 30px 10px;">
        <tr>
            <td align="center">
                <!-- MAIN EMAIL CONTAINER -->
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #FFFFFF; border-radius: 12px; overflow: hidden; border: 1px solid #E5E7EB;">
                    
                    <!-- HEADER SECTION -->
                    <tr>
                        <td align="center" style="background-color: #0D4F3B; padding: 32px 20px; text-align: center;">
                            <!-- LOGO IMAGE (កែទំហំ width ឱ្យធំជាងមុននៅទីនេះ) -->
                            <img src="{{ $logoUrl }}" alt="Aura Logo" width="90" style="display: block; margin: 0 auto 12px auto; max-width: 90px; height: auto; border: 0; outline: none; text-decoration: none;">
                            
                            <h1 style="color: #FFFFFF; font-size: 22px; font-weight: 700; letter-spacing: 0.18em; margin: 0 0 6px 0; text-transform: uppercase;">AURA RESTAURANT</h1>
                            <p style="color: #EAF4F0; font-size: 12px; font-weight: 400; letter-spacing: 0.08em; margin: 0; text-transform: uppercase;">Contact Inquiry Notification</p>
                        </td>
                    </tr>

                    <!-- CONTENT BODY SECTION -->
                    <tr>
                        <td style="padding: 28px 24px;">
                            
                            <!-- TITLE & DESCRIPTION -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom: 22px;">
                                <tr>
                                    <td>
                                        <h2 style="color: #0D4F3B; font-size: 20px; font-weight: 700; margin: 0 0 6px 0;">Contact Details</h2>
                                        <p style="color: #6B7280; font-size: 13px; line-height: 1.5; margin: 0;">A new message has been received through the Aura website.</p>
                                    </td>
                                </tr>
                            </table>

                            <!-- INFORMATION CARD CONTAINER -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #F9FAFB; border-radius: 8px; border: 1px solid #E5E7EB;">
                                
                                <!-- WEBSITE -->
                                <tr>
                                    <td style="padding: 12px 18px; border-bottom: 1px solid #E5E7EB;">
                                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                            <tr>
                                                <td width="35%" style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280; vertical-align: middle;">Website</td>
                                                <td width="65%" style="font-size: 13px; font-weight: 600; color: #1F2937; text-align: right; vertical-align: middle;">
                                                    <span style="display: inline-block; background-color: #EAF4F0; color: #0D4F3B; padding: 3px 10px; border-radius: 4px;">{{ $domainName ?? 'N/A' }}</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- SENDER NAME -->
                                <tr>
                                    <td style="padding: 12px 18px; border-bottom: 1px solid #E5E7EB;">
                                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                            <tr>
                                                <td width="35%" style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280; vertical-align: middle;">Sender Name</td>
                                                <td width="65%" style="font-size: 13px; font-weight: 600; color: #1F2937; text-align: right; vertical-align: middle; word-break: break-word;">{{ $contact->name ?? 'N/A' }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- EMAIL -->
                                <tr>
                                    <td style="padding: 12px 18px; border-bottom: 1px solid #E5E7EB;">
                                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                            <tr>
                                                <td width="35%" style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280; vertical-align: middle;">Email</td>
                                                <td width="65%" style="font-size: 13px; font-weight: 600; color: #1F2937; text-align: right; vertical-align: middle; word-break: break-word;">{{ $contact->email ?? 'N/A' }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- SUBJECT -->
                                <tr>
                                    <td style="padding: 12px 18px;">
                                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                            <tr>
                                                <td width="35%" style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280; vertical-align: middle;">Subject</td>
                                                <td width="65%" style="font-size: 13px; font-weight: 600; color: #0D4F3B; text-align: right; vertical-align: middle; word-break: break-word;">{{ $contact->subject ?? 'N/A' }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                            </table>

                            <!-- MESSAGE SECTION -->
                            @if(!empty($contact->message))
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-top: 20px;">
                                <tr>
                                    <td>
                                        <p style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280; margin: 0 0 6px 0;">Message</p>
                                        <div style="background-color: #F9FAFB; padding: 12px 14px; border-left: 3px solid #0D4F3B; border-radius: 0 6px 6px 0; color: #374151; font-size: 13px; line-height: 1.5; word-break: break-word;">
                                            {{ $contact->message }}
                                        </div>
                                    </td>
                                </tr>
                            </table>
                            @endif

                        </td>
                    </tr>

                    <!-- FOOTER SECTION -->
                    <tr>
                        <td align="center" style="background-color: #F8FAF9; padding: 16px 20px; text-align: center; border-top: 1px solid #E5E7EB;">
                            <p style="color: #0D4F3B; font-size: 11px; font-weight: 700; letter-spacing: 0.05em; margin: 0 0 3px 0; text-transform: uppercase;">AURA</p>
                            <p style="color: #9CA3AF; font-size: 10px; margin: 0;">Customer Support System &bull; This notification was generated from the Aura website.</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>