@extends('emails.layout.main')

@section('content')
    <!-- Body -->
    <tr>
        <td style="padding:30px; color:#333333;">

            <p style="font-size:15px; margin-bottom:15px;">
                A new enquiry has been submitted via the website contact form.
            </p>

            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;">
                <tr>
                    <td style="padding:10px; background:#f7f7f7; font-size:14px;"><strong>Name</strong></td>
                    <td style="padding:10px; font-size:14px;">{{ $name }}</td>
                </tr>
                <tr>
                    <td style="padding:10px; background:#f7f7f7; font-size:14px;"><strong>Email</strong></td>
                    <td style="padding:10px; font-size:14px;">{{ $email }}</td>
                </tr>
                <tr>
                    <td style="padding:10px; background:#f7f7f7; font-size:14px;"><strong>Phone</strong></td>
                    <td style="padding:10px; font-size:14px;">{{ $phone ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding:10px; background:#f7f7f7; font-size:14px;"><strong>Submitted On</strong></td>
                    <td style="padding:10px; font-size:14px;">{{ $submittedAt }}</td>
                </tr>
            </table>

            <p style="font-size:14px; margin-bottom:8px;"><strong>Message:</strong></p>

            <div
                style="
                    background:#f7f7f7;
                    padding:15px;
                    border-radius:6px;
                    font-size:14px;
                    line-height:1.6;
                ">
                {{ $messageContent }}
            </div>

            <p style="font-size:14px; margin-top:20px;">
                Please follow up with the visitor as soon as possible.
            </p>

        </td>
    </tr>
@endsection
