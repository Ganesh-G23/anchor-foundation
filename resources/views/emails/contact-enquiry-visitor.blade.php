@extends('emails.layout.main')

@section('content')
    <!-- Body -->
    <tr>
        <td style="padding:30px; color:#333333;">
            <p style="font-size:16px; margin:0 0 15px;">
                Hello {{ $name }},
            </p>

            <p style="font-size:15px; line-height:1.6; margin-bottom:20px;">
                Thank you for reaching out to <strong>Anchor Foundation</strong>.
                We have received your enquiry and our team will get back to you shortly.
            </p>

            <p style="font-size:14px; margin-bottom:8px;"><strong>Your Message:</strong></p>

            <div
                style="
                    background:#f7f7f7;
                    padding:15px;
                    border-radius:6px;
                    font-size:14px;
                    line-height:1.6;
                    color:#444;
                ">
                {{ $messageContent }}
            </div>

            <p style="font-size:14px; margin-top:20px;">
                Thank you for your patience and interest in our mission.
            </p>

            <p style="font-size:14px;">
                Warm regards,<br>
                Team Anchor Foundation
            </p>
        </td>
    </tr>
@endsection
