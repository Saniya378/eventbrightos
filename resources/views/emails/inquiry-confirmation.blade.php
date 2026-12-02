<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Eventbrightos Consultation Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #F8F5F0; color: #1A2336; padding: 24px; margin: 0;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #FFFFFF; border: 1px solid #E8E3DA; border-radius: 6px; padding: 28px;">
        <p style="font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: #C8A45D; font-weight: bold; margin: 0 0 8px;">
            EVENTBRIGHTOS
        </p>
        <h1 style="font-size: 22px; color: #141E33; margin: 0 0 16px;">Consultation Confirmation</h1>

        <p style="font-size: 15px; line-height: 1.6; margin: 0 0 16px;">
            Dear {{ $inquiry->name }},
        </p>
        <p style="font-size: 15px; line-height: 1.6; margin: 0 0 20px;">
            Thank you for reaching out to <strong>Eventbrightos</strong>. This email confirms that our team has received your consultation inquiry and is reviewing your event details:
        </p>

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px;">
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #E8E3DA; color: #646D7E;">Event Type</td>
                <td style="padding: 8px 0; border-bottom: 1px solid #E8E3DA; font-weight: bold;">{{ $inquiry->event_type }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #E8E3DA; color: #646D7E;">Event Location</td>
                <td style="padding: 8px 0; border-bottom: 1px solid #E8E3DA; font-weight: bold;">{{ $inquiry->event_location }}</td>
            </tr>
            @if ($inquiry->event_date)
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #E8E3DA; color: #646D7E;">Preferred Date</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #E8E3DA; font-weight: bold;">{{ $inquiry->event_date }}</td>
                </tr>
            @endif
        </table>

        <p style="font-size: 14px; line-height: 1.6; margin: 0 0 16px;">
            If you need immediate assistance, you can call us directly at <strong>{{ config('eventbrightos.phone') }}</strong>.
        </p>

        <p style="font-size: 13px; color: #646D7E; margin: 24px 0 0; border-top: 1px solid #E8E3DA; padding-top: 14px;">
            Eventbrightos &middot; {{ config('eventbrightos.location') }}
        </p>
    </div>
</body>
</html>
