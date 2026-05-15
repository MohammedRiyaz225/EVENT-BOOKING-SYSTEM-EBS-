<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ticket - {{ $booking->booking_ref }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; margin: 0; padding: 0; }
        .ticket-container { width: 100%; border: 1px solid #ddd; border-radius: 10px; overflow: hidden; margin-top: 20px; }
        .header { background-color: #6c63ff; color: #fff; padding: 30px; text-align: center; }
        .content { padding: 40px; }
        .event-title { font-size: 24px; font-weight: bold; margin-bottom: 10px; color: #333; }
        .details-table { width: 100%; margin-top: 30px; border-collapse: collapse; }
        .details-table td { padding: 12px 0; border-bottom: 1px solid #eee; }
        .label { color: #888; font-size: 12px; text-transform: uppercase; }
        .value { font-size: 16px; font-weight: bold; color: #333; }
        .qr-section { margin-top: 40px; text-align: center; }
        .qr-code { background: #fff; padding: 15px; border: 1px solid #eee; display: inline-block; }
        .footer { padding: 20px; text-align: center; font-size: 11px; color: #999; background: #f9f9f9; border-top: 1px solid #eee; }
        .ref-id { font-family: monospace; font-size: 18px; color: #6c63ff; letter-spacing: 2px; }
    </style>
</head>
<body>
    <div style="text-align: center; margin-bottom: 10px;">
        <h2 style="color: #6c63ff; margin: 0;">EventBook</h2>
    </div>

    <div class="ticket-container">
        <div class="header">
            <div style="font-size: 14px; text-transform: uppercase; opacity: 0.8;">Official Admission Ticket</div>
            <div style="font-size: 28px; font-weight: bold; margin-top: 5px;">{{ $booking->booking_ref }}</div>
        </div>

        <div class="content">
            <div class="event-title">{{ $booking->event->title }}</div>
            <div style="color: #6c63ff; font-weight: bold; font-size: 18px;">
                {{ $booking->event->date->format('l, F d, Y') }}
            </div>

            <table class="details-table">
                <tr>
                    <td width="50%">
                        <div class="label">Attendee</div>
                        <div class="value">{{ $booking->user->name }}</div>
                    </td>
                    <td width="50%">
                        <div class="label">Tickets</div>
                        <div class="value">{{ $booking->tickets }}</div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="label">Venue</div>
                        <div class="value">{{ $booking->event->location }}</div>
                    </td>
                    <td>
                        <div class="label">Doors Open</div>
                        <div class="value">{{ $booking->event->time ? \Carbon\Carbon::parse($booking->event->time)->format('h:i A') : 'TBA' }}</div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="label">Status</div>
                        <div class="value" style="color: green;">CONFIRMED</div>
                    </td>
                    <td>
                        <div class="label">Total Paid</div>
                        <div class="value">₹{{ number_format($booking->total_price) }}</div>
                    </td>
                </tr>
            </table>

            <div class="qr-section">
                <div class="qr-code">
                    @php
                        $qrData = "REF: " . $booking->booking_ref . " | VENUE: " . $booking->event->location;
                    @endphp
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode($qrData) }}" width="150" height="150">
                </div>
                <div style="margin-top: 10px; font-weight: bold; color: #6c63ff;">SCAN AT {{ strtoupper($booking->event->location) }} ENTRANCE</div>
                <div style="font-size: 10px; color: #888;">Authorized Entry for {{ $booking->tickets }} Person(s)</div>
            </div>
        </div>

        <div class="footer">
            <p>This ticket is valid for one-time entry only. Please carry a valid ID proof along with this ticket.</p>
            <p>EventBook &copy; {{ date('Y') }} - Booking ID: {{ $booking->id }}</p>
        </div>
    </div>
</body>
</html>
