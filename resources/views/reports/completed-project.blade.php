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
    <htmlpageheader name="header" >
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
        <h1>Completed Project Report</h1>
        <span class="success-badge">Successfully Completed</span>

        <div class="section">
            <h3>1. Project Overview</h3>
            <table>
                <tr>
                    <th width="30%">Project Title</th>
                    <td>{{ $project->title ?? 'N/A' }}</td>
                </tr>
                @if ($project->sub_title)
                    <tr>
                        <th>Sub Title</th>
                        <td>{{ $project->sub_title }}</td>
                    </tr>
                @endif
                @if ($project->entity_name)
                    <tr>
                        <th>Partner Organization</th>
                        <td>{{ $project->entity_name }}</td>
                    </tr>
                @endif
                @if ($project->initiative && $project->initiative->name)
                    <tr>
                        <th>Initiative</th>
                        <td>{{ $project->initiative->name }}</td>
                    </tr>
                @endif
                @if ($project->location)
                    <tr>
                        <th>Location</th>
                        <td>{{ $project->location }}</td>
                    </tr>
                @endif
                @if ($project->start_date)
                    <tr>
                        <th>Start Date</th>
                        <td>{{ \Carbon\Carbon::parse($project->start_date)->format('d M Y') }}</td>
                    </tr>
                @endif
                <tr>
                    <th>Completion Date</th>
                    <td>{{ $completionDate }}</td>
                </tr>
            </table>
        </div>

        @if ($project->description)
            <div class="section">
                <h3>2. About the Project</h3>
                <div class="box">
                    {!! nl2br($project->description) !!}
                </div>
            </div>
        @endif

        <div class="section">
            <h3>3. Fundraising Summary</h3>
            <table>
                <tr>
                    <th width="60%">Budget Amount</th>
                    <td class="text-right">₹{{ number_format($totalBudget, 2) }}</td>
                </tr>
                <tr>
                    <th>Total Utilized</th>
                    <td class="text-right">₹{{ number_format($totalUtilized, 2) }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h3>4. Fund Utilization Breakdown</h3>
            <table>
                <tr>
                    <th>Date</th>
                    <th>Title</th>
                    <th width="30%">Amount (₹)</th>
                </tr>
                @forelse($utilizations as $utilization)
                    <tr>
                        <td>{{ $utilization->utilization_date ? \Carbon\Carbon::parse($utilization->utilization_date)->format('d M Y') : 'N/A' }}
                        </td>
                        <td>{{ $utilization->title ?? 'N/A' }}</td>
                        <td class="text-right">{{ number_format($utilization->amount, 2) }}</td>
                    </tr>
                    @if ($utilization->description)
                        <tr>
                            <td colspan="3" class="small-text">{{ $utilization->description }}</td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No utilization records found</td>
                    </tr>
                @endforelse
                <tr>
                    <th colspan="2">Total Utilized</th>
                    <th class="text-right">₹{{ number_format($totalUtilized, 2) }}</th>
                </tr>
            </table>
        </div>

        <div class="section">
            <h3>5. Implementation & Verification</h3>
            <div class="box">
                Funds were disbursed in milestone-based transfers after verification.
                Anchor Foundation monitored utilization and obtained official
                receipts, invoices, and confirmation letters from the partner organization.
            </div>
        </div>

        @if ($project->entity_name)
            <div class="section">
                <h3>6. Partner Declaration</h3>
                <div class="box">
                    We confirm that the funds received through Anchor Foundation were
                    utilized strictly for the stated purpose and all supporting documents
                    have been shared.
                    <br><br>
                    @if ($project->entity_name)
                        <strong>Organization:</strong> {{ $project->entity_name }}<br>
                    @endif
                    @if ($project->entity_registration_number)
                        <strong>Registration Number:</strong> {{ $project->entity_registration_number }}<br>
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
