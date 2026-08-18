@extends('emails.layout.main')

@section('content')

<!-- Body -->
<tr>
    <td style="padding:30px; color:#333333;">
        <p style="font-size:16px; margin:0 0 15px;">
            Assalamu Alaikum {{ $recipientName }},
        </p>

        <p style="font-size:15px; margin:0 0 20px; line-height:1.6;">
            A new cause has been successfully created on <strong>Anchor Foundation</strong>.
        </p>

        <!-- Cause Details -->
        <table width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0; border-collapse:collapse;">
            <tr>
                <td style="padding:10px; background:#f7f7f7; font-size:14px;">
                    <strong>Cause Title</strong>
                </td>
                <td style="padding:10px; font-size:14px;">
                    {{ $causeTitle }}
                </td>
            </tr>
            <tr>
                <td style="padding:10px; background:#f7f7f7; font-size:14px;">
                    <strong>Target Amount</strong>
                </td>
                <td style="padding:10px; font-size:14px;">
                    ₹{{ number_format($targetAmount) }}
                </td>
            </tr>
            <tr>
                <td style="padding:10px; background:#f7f7f7; font-size:14px;">
                    <strong>Created By</strong>
                </td>
                <td style="padding:10px; font-size:14px;">
                    {{ $createdBy }}
                </td>
            </tr>
        </table>

        <!-- Status Info -->
        <p style="font-size:14px; line-height:1.6; margin:0 0 15px;">
            @if($isAdmin)
                Please review this cause and take the necessary approval action.
            @else
                Your cause is currently under review. You will be notified once it is approved and live for donations.
            @endif
        </p>

        <p style="font-size:14px; margin:0; line-height:1.6;">
            JazakAllahu Khair for contributing towards meaningful initiatives.
        </p>
    </td>
</tr>

@endsection
