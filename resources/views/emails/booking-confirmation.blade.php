<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 20px auto; border: 1px solid #eee; border-radius: 10px; overflow: hidden; }
        .header { background: #6c63ff; color: #ffffff; padding: 30px; text-align: center; }
        .content { padding: 30px; background: #fff; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #777; }
        .ticket-box { background: #f0f0ff; border: 2px dashed #6c63ff; border-radius: 10px; padding: 20px; margin: 20px 0; }
        .btn { background: #6c63ff; color: #fff; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; }
        .label { color: #888; font-size: 12px; text-transform: uppercase; margin-bottom: 5px; }
        .value { font-weight: bold; color: #333; font-size: 16px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin:0;font-size:24px;">Booking Confirmed!</h1>
            <p style="margin:10px 0 0;opacity:0.9;">See you at the event, {{ $booking->user->name }}!</p>
        </div>
        <div class="content">
            <p>Hi {{ $booking->user->name }},</p>
            <p>Your booking for <strong>{{ $booking->event->title }}</strong> is confirmed. Below are your booking details.</p>

            <div class="ticket-box">
                <table width="100%">
                    <tr>
                        <td>
                            <div class="label">Booking Ref</div>
                            <div class="value" style="color:#6c63ff;font-family:monospace;">{{ $booking->booking_ref }}</div>
                        </td>
                        <td align="right">
                            <div class="label">Tickets</div>
                            <div class="value">{{ $booking->tickets }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <div class="label">Event Date & Time</div>
                            <div class="value">{{ $booking->event->date->format('l, F d, Y') }} at {{ $booking->event->time ? \Carbon\Carbon::parse($booking->event->time)->format('h:i A') : 'TBA' }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <div class="label">Location</div>
                            <div class="value">{{ $booking->event->location }}</div>
                        </td>
                    </tr>
                </table>
            </div>

            <p style="text-align: center; margin-top: 30px;">
                <a href="{{ url('/my-bookings') }}" class="btn">View My Bookings</a>
            </p>

            <p style="font-size: 14px; color: #666; margin-top: 30px;">
                Please present this email or the booking reference at the venue for entry.
            </p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} EventBook. All rights reserved.</p>
            <p>This is an automated email, please do not reply.</p>
        </div>
    </div>
</body>
</html>
