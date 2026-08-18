@extends('emails.layout.main')

@section('content')
    <!-- Body -->
    <tr>
        <td style="padding:30px; color:#333333;">
            <p style="font-size:16px; margin:0 0 15px;">
                Assalamu Alaikum {{ $recipientName }},
            </p>

            @if ($isAdmin)
                <p style="font-size:15px; margin:0 0 20px; line-height:1.6;">
                    A new donation has been received for the following cause.
                </p>
            @else
                <p style="font-size:15px; margin:0 0 20px; line-height:1.6;">
                    Thank you for your generous donation on <strong>Anchor Foundation</strong>.
                    Your support truly makes a difference.
                </p>
            @endif

            <!-- Donation Details -->
            <table width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0; border-collapse:collapse;">
                <tr>
                    <td style="padding:10px; background:#f7f7f7; font-size:14px;">
                        <strong>Cause</strong>
                    </td>
                    <td style="padding:10px; font-size:14px;">
                        {{ $causeTitle }}
                    </td>
                </tr>
                <tr>
                    <td style="padding:10px; background:#f7f7f7; font-size:14px;">
                        <strong>Donation Amount</strong>
                    </td>
                    <td style="padding:10px; font-size:14px;">
                        ₹{{ number_format($amount) }}
                    </td>
                </tr>
                <tr>
                    <td style="padding:10px; background:#f7f7f7; font-size:14px;">
                        <strong>Donor Name</strong>
                    </td>
                    <td style="padding:10px; font-size:14px;">
                        {{ $donorName }}
                    </td>
                </tr>
                <tr>
                    <td style="padding:10px; background:#f7f7f7; font-size:14px;">
                        <strong>Transaction ID</strong>
                    </td>
                    <td style="padding:10px; font-size:14px;">
                        {{ $transactionId }}
                    </td>
                </tr>
            </table>

            @if (!$isAdmin)
                <p style="font-size:14px; line-height:1.6; margin:0 0 10px;">
                    May Allah reward you for your kindness and accept your contribution.
                </p>
            @endif

            <p style="font-size:14px; margin:0; line-height:1.6;">
                JazakAllahu Khair,<br>
                Team Anchor Foundation
            </p>
        </td>
    </tr>
@endsection
