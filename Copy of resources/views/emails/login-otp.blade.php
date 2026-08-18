@extends('emails.layout.main')

@section('content')

<!-- Body -->
<tr>
    <td style="padding:30px; color:#333333;">
        <p style="font-size:16px; margin:0 0 15px;">
            Assalamu Alaikum,
        </p>

        <p style="font-size:15px; margin:0 0 20px; line-height:1.6;">
            You requested an OTP for your account on <strong>Anchor Foundation</strong>.
            Please use the OTP below to complete your request.
        </p>

        <!-- OTP Box -->
        <div style="text-align:center; margin:30px 0;">
            <span style="
                display:inline-block;
                background-color:#eaf3ec;
                color:#186017;
                font-size:28px;
                letter-spacing:6px;
                padding:15px 25px;
                border-radius:6px;
                font-weight:bold;
            ">
                {{ $otp }}
            </span>
        </div>

        <p style="font-size:14px; margin:0 0 15px; line-height:1.6;">
            This OTP is valid for <strong>15 minutes</strong>.
            Please do not share it with anyone.
        </p>

        <p style="font-size:14px; margin:0; line-height:1.6;">
            If you did not request this OTP, you can safely ignore this email.
            Your account remains secure.
        </p>
    </td>
</tr>

@endsection
