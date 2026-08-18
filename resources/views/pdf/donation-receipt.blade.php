<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Donation Receipt | Anchor Foundation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 20px;
        }

        .receipt {
            max-width: 800px;
            margin: auto;
            background: #ffffff;
            padding: 30px;
            border: 1px solid #ddd;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #2e7d32;
            padding-bottom: 15px;
        }

        .header h1 {
            margin: 10px 0 5px;
            color: #2e7d32;
        }

        .section {
            margin-top: 25px;
        }

        .section h3 {
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table td {
            padding: 8px;
            border: 1px solid #ddd;
        }

        .amount {
            font-size: 18px;
            font-weight: bold;
            color: #2e7d32;
        }

        .footer {
            margin-top: 30px;
            font-size: 13px;
            color: #555;
        }

        .signature {
            margin-top: 40px;
            text-align: right;
        }
    </style>
</head>

<body>

    <div class="receipt">

        <div class="header">
            <h1>Anchor Foundation</h1>
            <p>Registered Charitable Organization</p>
            <p>Website: www.anchorfoundation.org | Email: support@anchorfoundation.org</p>
        </div>

        <div class="section">
            <h3>Donation Receipt</h3>
            <table>
                <tr>
                    <td><strong>Receipt No:</strong> {{ $donationId }}</td>
                    <td><strong>Date:</strong> {{ $donationDate }}</td>
                </tr>
                <tr>
                    <td><strong>Mode of Donation:</strong> {{ $paymentMethod }}</td>
                    <td><strong>Donation ID:</strong> {{ $donationId }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h3>Donor Details</h3>
            <table>
                <tr>
                    <td><strong>Name:</strong> {{ $donorName }}</td>
                    <td><strong>Mobile:</strong> {{ $donorContact }}</td>
                </tr>
                <tr>
                    <td><strong>Email:</strong> {{ $donorEmail }}</td>
                    <td>
                        {{-- <strong>PAN:</strong> ABCDE1234F --}}
                    </td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h3>Donation Details</h3>
            <table>
                <tr>
                    <td><strong>Donation Type:</strong></td>
                    <td>{{ $donationType ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Amount Donated:</strong></td>
                    <td class="amount">₹ {{ $amount }} /-</td>
                </tr>
                <tr>
                    <td><strong>Amount in Words:</strong></td>
                    <td>Rupees {{ $amountInWords }} Only</td>
                </tr>
                <tr>
                    <td><strong>Purpose:</strong></td>
                    <td>Charitable Donation</td>
                </tr>
            </table>
        </div>

        <div class="footer">
            <p>
                This is to acknowledge receipt of the above donation. The amount shall be utilized
                solely for charitable purposes as stated by the donor and in compliance with
                applicable laws. Donations once made are non-refundable except in special cases
                as per platform policy.
            </p>
        </div>

        <div class="signature">
            <p><strong>For Anchor Foundation</strong></p>
            <p>Authorized Signatory</p>
            <p><em>This is a system-generated receipt.</em></p>
        </div>

    </div>

</body>

</html>
