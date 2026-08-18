<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <style>
        @page {
            margin: 20mm 15mm 25mm 15mm;
            header: html_header;
            footer: html_footer;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h1,
        h2,
        h3 {
            color: #0a5c4a;
            margin-bottom: 5px;
        }

        .section {
            margin-bottom: 20px;
        }

        .box {
            border: 1px solid #ddd;
            padding: 10px;
            background: #f9fdfb;
        }

        .box p {
            margin: 0 0 10px 0;
        }

        .box p:empty {
            min-height: 10px;
        }

        .box h2 {
            margin: 0 0 10px 0;
        }

        .box .ql-align-justify {
            text-align: justify;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        table th,
        table td {
            border: 1px solid #ccc;
            padding: 6px;
        }

        table th {
            background-color: #f0f5f3;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .success-badge {
            display: inline-block;
            padding: 4px 8px;
            background: #28a745;
            color: #fff;
            font-size: 10px;
        }

        .small-text {
            font-size: 10px;
            color: #777;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <htmlpageheader name="header">
        <table width="100%">
            <tr>
                <td width="70%">
                    <h2>Anchor Foundation</h2>
                    <span class="small-text">Crowdfunding Transparency Report</span>
                </td>
                <td width="30%" class="text-right">
                    <img src="{{ asset('logo.png') }}" width="110">
                </td>
            </tr>
        </table>
        <hr>
    </htmlpageheader>


    <!-- CONTENT -->
    <div style="padding-top: 5px;">
        <h1>Completed Cause Report</h1>
        <span class="success-badge">Successfully Completed</span>

        <div class="section">
            <h3>1. Cause Overview</h3>
            <table>
                <tr>
                    <th width="30%">Cause Title</th>
                    <td>{{ $cause->name ?? 'N/A' }}</td>
                </tr>
                @if ($cause->entityRegistration)
                    <tr>
                        <th>Beneficiary Organization</th>
                        <td>{{ $cause->entityRegistration->name ?? ($cause->entityRegistration->organization_name ?? 'N/A') }}
                        </td>
                    </tr>
                @endif
                @if ($cause->created_at)
                    <tr>
                        <th>Campaign Start Date</th>
                        <td>{{ \Carbon\Carbon::parse($cause->approved_at)->format('d M Y') }}</td>
                    </tr>
                @endif
                <tr>
                    <th>Category</th>
                    <td>
                        @if ($cause->causeApplicationCategories && $cause->causeApplicationCategories->count() > 0)
                            {{ $cause->causeApplicationCategories->map(function ($cat) {return $cat->causeCategory->name ?? '';})->filter()->implode(', ') }}
                        @else
                            {{ $cause->causeCategory->name ?? 'N/A' }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Location</th>
                    <td>
                        @if ($cause->entityRegistration)
                            {{ $cause->entityRegistration->address ?? 'N/A' }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Campaign Period</th>
                    <td>{{ \Carbon\Carbon::parse($cause->approved_at)->format('d M Y') }} -
                        {{ \Carbon\Carbon::parse($cause->completed_at)->format('d M Y') }}</td>
                </tr>
                <tr>
                    <th>Completion Date</th>
                    <td>{{ \Carbon\Carbon::parse($cause->completed_at)->format('d M Y') }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h3>2. About the Cause</h3>
            <div class="box">
                @if ($cause->description)
                    {!! $cause->description !!}
                @else
                    This campaign was initiated to support the cause and make a positive impact in the community.
                    Anchor Foundation onboarded the Beneficiaries, conducted due diligence, and launched the fundraising
                    campaign to complete the cause successfully.
                @endif
            </div>
        </div>

        <div class="section">
            <h3>3. Fundraising Summary</h3>
            <table>
                <tr>
                    <th width="60%">Total Settled Amount</th>
                    <td class="text-right">₹{{ number_format($totalRaised, 2) }}</td>
                </tr>
                <tr>
                    <th>Total Utilized</th>
                    <td class="text-right">₹{{ number_format($totalUtilized, 2) }}</td>
                </tr>
                @if (isset($totalDonors) && $totalDonors > 0)
                    <tr>
                        <th>Total Donors</th>
                        <td class="text-right">{{ $totalDonors }}</td>
                    </tr>
                @endif
            </table>
        </div>

        <div class="section">
            <h3>4. Fund Utilization Breakdown</h3>
            <table>
                <tr>
                    <th>Expense Head</th>
                    <th width="30%">Amount (₹)</th>
                </tr>
                @forelse($utilizations as $utilization)
                    <tr>
                        <td>{{ $utilization->title ?? 'N/A' }}</td>
                        <td class="text-right">{{ number_format($utilization->amount, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center">No utilization records found</td>
                    </tr>
                @endforelse
                <tr>
                    <th>Total Utilized</th>
                    <th class="text-right">₹{{ number_format($totalUtilized, 2) }}</th>
                </tr>
            </table>
        </div>

        <div class="section">
            <h3>5. Implementation & Verification</h3>
            <div class="box">
                Funds were disbursed in milestone-based transfers after verification.
                Anchor Foundation monitored utilization and obtained official
                receipts, invoices, and confirmation letters from the Beneficiaries.
            </div>
        </div>

        <div class="section">
            <h3>6. Beneficiary Impact</h3>
            <table>
                <tr>
                    <th width="40%">Total Beneficiaries</th>
                    <td>{{ $totalDonors }}</td>
                </tr>
                <tr>
                    <th>Community Impact</th>
                    <td>Positive impact on the community through successful completion of the cause.</td>
                </tr>
            </table>
        </div>

        @if ($cause->entityRegistration)
            <div class="section">
                <h3>7. Partner Declaration</h3>
                <div class="box">
                    We confirm that the funds received through Anchor Foundation were
                    utilized strictly for the stated purpose and all supporting documents
                    have been shared.
                    <br><br>
                    <strong>Organization:</strong>
                    {{ $cause->entityRegistration->name ?? ($cause->entityRegistration->organization_name ?? 'N/A') }}<br>
                    @if ($cause->entityRegistration->registration_number)
                        <strong>Registration Number:</strong> {{ $cause->entityRegistration->registration_number }}<br>
                    @endif
                    <strong>Date:</strong> {{ $completionDate }}
                </div>
            </div>
        @endif

        <div class="section">
            <h3>8. Transparency Note</h3>
            <div class="box">
                Anchor Foundation acts as a crowdfunding facilitator ensuring
                responsible fundraising, ethical marketing, milestone-based fund transfer,
                utilization monitoring, and public transparency reporting.
            </div>
        </div>
    </div>
    <!-- FOOTER -->
    <htmlpagefooter name="footer">
        <hr>
        <table width="100%">
            <tr>
                <td width="70%" class="small-text">
                    © 2026 Anchor Foundation | www.anchorfoundation.org
                </td>
                <td width="30%" class="text-right small-text">
                    Page {PAGENO} of {nbpg}
                </td>
            </tr>
        </table>
    </htmlpagefooter>
</body>

</html>
