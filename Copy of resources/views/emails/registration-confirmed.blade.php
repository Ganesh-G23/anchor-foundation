@extends('emails.layout.main')

@section('content')

<!-- Body -->
<tr>
    <td style="padding:30px; color:#333333;">

        <p style="font-size:16px; margin:0 0 15px;">
            Assalamu Alaikum {{ $recipientName }},
        </p>

        @if($isAdmin)
            <p style="font-size:15px; line-height:1.6; margin:0 0 20px;">
                A new user has successfully completed registration on
                <strong>Anchor Foundation</strong>.
            </p>
        @else
            <p style="font-size:15px; line-height:1.6; margin:0 0 20px;">
                Welcome to <strong>Anchor Foundation</strong>.
                Your registration is complete and your account is now active.
            </p>
        @endif

        <!-- User Details -->
        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;">
            <tr>
                <td style="padding:10px; background:#f7f7f7; font-size:14px;">
                    <strong>Name</strong>
                </td>
                <td style="padding:10px; font-size:14px;">
                    {{ $userName }}
                </td>
            </tr>
            <tr>
                <td style="padding:10px; background:#f7f7f7; font-size:14px;">
                    <strong>Email</strong>
                </td>
                <td style="padding:10px; font-size:14px;">
                    {{ $userEmail }}
                </td>
            </tr>
            <tr>
                <td style="padding:10px; background:#f7f7f7; font-size:14px;">
                    <strong>Registered On</strong>
                </td>
                <td style="padding:10px; font-size:14px;">
                    {{ $registeredAt }}
                </td>
            </tr>
        </table>

        @if(!$isAdmin)
            <p style="font-size:14px; line-height:1.6; margin:0 0 15px;">
                You can now create causes, support initiatives, and donate
                towards meaningful projects.
            </p>

            <div style="
                background:#eaf3ec;
                color:#186017;
                padding:15px;
                border-radius:6px;
                text-align:center;
                font-weight:bold;
                font-size:15px;
                margin-bottom:20px;
            ">
                Start making a difference today.
            </div>
        @else
            <p style="font-size:14px; line-height:1.6; margin:0 0 15px;">
                You can review and manage this user from the admin dashboard.
            </p>
        @endif

        <p style="font-size:14px; margin:0;">
            JazakAllahu Khair,<br>
            Team Anchor Foundation
        </p>

    </td>
</tr>

@endsection
