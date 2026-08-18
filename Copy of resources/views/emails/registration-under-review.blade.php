@extends('emails.layout.main')

@section('content')

<!-- Body -->
<tr>
    <td style="padding:30px; color:#333333;">
        <p style="font-size:16px; margin:0 0 15px;">
            Assalamu Alaikum {{ $recipientName }},
        </p>

        <p style="font-size:15px; margin:0 0 20px; line-height:1.6;">
            Thank you for completing your registration on <strong>Anchor Foundation</strong>.
            Your registration has been received and is now under review.
        </p>

        <!-- Registration Details -->
        <table width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0; border-collapse:collapse;">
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
                    <strong>Registration ID</strong>
                </td>
                <td style="padding:10px; font-size:14px;">
                    {{ $registrationId }}
                </td>
            </tr>
            <tr>
                <td style="padding:10px; background:#f7f7f7; font-size:14px;">
                    <strong>Submitted On</strong>
                </td>
                <td style="padding:10px; font-size:14px;">
                    {{ $submittedAt }}
                </td>
            </tr>
        </table>

        <!-- Review Status Info -->
        <div style="
            background:#fff9e6;
            border-left:4px solid #ffc107;
            padding:15px;
            margin:20px 0;
            border-radius:4px;
        ">
            <p style="font-size:14px; line-height:1.6; margin:0 0 10px;">
                <strong>What happens next?</strong>
            </p>
            <p style="font-size:14px; line-height:1.6; margin:0;">
                Our team will review your registration and documents. This process typically takes 1-3 business days.
                You will receive an email notification once your registration status is updated.
            </p>
        </div>

        <p style="font-size:14px; line-height:1.6; margin:0 0 15px;">
            Once your registration is approved, you will be able to:
        </p>

        <ul style="font-size:14px; line-height:1.8; margin:0 0 20px; padding-left:20px;">
            <li>Create causes and raise funds</li>
            <li>Support initiatives and donate</li>
            <li>Access your dashboard and manage your profile</li>
        </ul>

        <p style="font-size:14px; margin:0; line-height:1.6;">
            We appreciate your patience. If you have any questions, please feel free to contact our support team.
        </p>

        <p style="font-size:14px; margin-top:25px; line-height:1.6;">
            JazakAllahu Khair,<br>
            Team Anchor Foundation
        </p>
    </td>
</tr>

@endsection
