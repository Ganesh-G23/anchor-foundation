<!DOCTYPE html>
<html>
<head>
    <title>Your Donation Receipt</title>
</head>
<body>
    <h2>Thank You, {{ $donorName }}!</h2>
    <p>Your donation of ₹{{ number_format($amount, 2) }} has been received successfully.</p>

    <p><strong>Donation ID:</strong> {{ $donationId }}</p>
    <p><strong>Date:</strong> {{ $date }}</p>

    <p>We truly appreciate your generosity!</p>
    <p>Best Regards, <br> Anchor Foundation</p>
</body>
</html>
