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
                    A new donation has been received for the following initiative.
                </p>
            @else
                <p style="font-size:15px; margin:0 0 20px; line-height:1.6;">
                    Thank you for supporting an initiative on <strong>Anchor Foundation</strong>.
                    Your contribution helps turn ideas into real impact.
                </p>
            @endif

            <!-- Donation Details -->
            <table width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0; border-collapse:collapse;">
                <tr>
                    <td style="padding:10px; background:#f7f7f7; font-size:14px;">
                        <strong>Initiative</strong>
                    </td>
                    <td style="padding:10px; font-size:14px;">
                        {{ $initiativeTitle }}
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
                    May Allah accept your contribution and multiply its reward.
                </p>
            @endif

            <p style="font-size:14px; margin:0; line-height:1.6;">
                JazakAllahu Khair,<br>
                Team Anchor Foundation
            </p>
        </td>
    </tr>
@endsection
