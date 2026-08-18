@extends('emails.layout.main')

@section('content')

<!-- Body -->
<tr>
    <td style="padding:30px; color:#333333;">
        <p style="font-size:16px; margin:0 0 15px;">
            Assalamu Alaikum {{ $userName }},
        </p>

        <p style="font-size:15px; margin:0 0 20px; line-height:1.6;">
            Your cause on <strong>Anchor Foundation</strong> has been reviewed.
            Below is the current status of your submission.
        </p>

        <!-- Cause Summary -->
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
                    <strong>Status</strong>
                </td>
                <td style="padding:10px; font-size:14px;">
                    {{ ucfirst($status) }}
                </td>
            </tr>
        </table>

        <!-- Status Message -->
        @if($status === 'approved')
            <p style="font-size:15px; line-height:1.6; margin:0 0 15px;">
                Alhamdulillah! Your cause has been <strong style="color:#186017;">approved</strong>
                and is now live for donations.
            </p>

            <p style="font-size:14px; margin:0; line-height:1.6;">
                You can now start sharing your cause and make an impact.
            </p>

        @elseif($status === 'rejected')
            <p style="font-size:15px; line-height:1.6; margin:0 0 15px; color:#b00020;">
                Unfortunately, your cause has been rejected after review.
            </p>

            <p style="font-size:14px; margin:0 0 10px; line-height:1.6;">
                Reason:
            </p>

            <p style="font-size:14px; background:#fff3f3; padding:10px; border-radius:4px;">
                {{ $remarks ?? 'Not specified' }}
            </p>

        @else
            <p style="font-size:15px; line-height:1.6; margin:0 0 15px;">
                Your cause is currently <strong>on hold</strong> and may require additional review or information.
            </p>

            <p style="font-size:14px; margin:0; line-height:1.6;">
                We will update you once the review is complete.
            </p>
        @endif

        <p style="font-size:14px; margin-top:25px; line-height:1.6;">
            JazakAllahu Khair for your patience and trust in Anchor Foundation.
        </p>
    </td>
</tr>

@endsection
