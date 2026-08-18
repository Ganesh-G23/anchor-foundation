@extends('admin.layouts.app')
@section('content')
@php
    $charts = data_get($stats, 'donation_charts', []);
    $recentRows = $recentDonations ?? [];
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="mb-4">Dashboard</h4>

    <div class="row g-4 mb-4">
        @foreach ([
            ['title' => 'Total Donation', 'count' => data_get($stats, 'total_donation.count', 0), 'amount' => data_get($stats, 'total_donation.amount', 0), 'icon' => 'tabler-currency-rupee', 'color' => 'primary'],
            ['title' => "Today's Donation", 'count' => data_get($stats, 'today_donation.count', 0), 'amount' => data_get($stats, 'today_donation.amount', 0), 'icon' => 'tabler-calendar-event', 'color' => 'success'],
            ['title' => 'This Week', 'count' => data_get($stats, 'week_donation.count', 0), 'amount' => data_get($stats, 'week_donation.amount', 0), 'icon' => 'tabler-calendar-week', 'color' => 'info'],
            ['title' => 'This Month', 'count' => data_get($stats, 'month_donation.count', 0), 'amount' => data_get($stats, 'month_donation.amount', 0), 'icon' => 'tabler-calendar-month', 'color' => 'warning'],
        ] as $card)
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between">
                            <div class="content-left">
                                <span class="text-heading">{{ $card['title'] }}</span>
                                <div class="d-flex align-items-center my-1">
                                    <h4 class="mb-0 me-2">₹{{ number_format((float) $card['amount'], 2) }}</h4>
                                </div>
                                <small class="text-muted">{{ number_format((int) $card['count']) }} donations</small>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-{{ $card['color'] }}">
                                    <i class="icon-base ti {{ $card['icon'] }} icon-26px"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Donations</h5>
        </div>
        <div class="card-body">
            <ul class="nav nav-tabs mb-4" id="chart-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" type="button" role="tab" data-chart-tab="today">Today</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" type="button" role="tab" data-chart-tab="week">This Week</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" type="button" role="tab" data-chart-tab="month">This Month</button>
                </li>
            </ul>

            <div class="position-relative" style="min-height: 350px;">
                <canvas id="donationChart" height="350"></canvas>
                <div id="chart-empty-state" class="chart-empty-state d-none">
                    <i class="icon-base ti tabler-chart-bar-off icon-48px text-muted mb-2"></i>
                    <p class="text-muted mb-0">No donations in this period</p>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-4 mt-4">
                <div>
                    <small class="text-muted d-block">Total Amount</small>
                    <h6 class="mb-0 text-primary" id="chart-total-amount">₹0.00</h6>
                </div>
                <div>
                    <small class="text-muted d-block">Total Donations</small>
                    <h6 class="mb-0 text-success" id="chart-total-count">0</h6>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Recent Donations</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Donor</th>
                            <th class="text-end">Amount</th>
                            <th>Created At</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentRows as $index => $row)
                            @php
                                $row = (array) $row;
                                $paymentStatus = data_get($row, 'order.payment_status', data_get($row, 'payment_status', '0'));
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-medium">{{ $row['donor_name'] ?? '—' }}</div>
                                    <small class="text-muted">{{ $row['donor_email'] ?? '—' }}</small>
                                </td>
                                <td class="text-end">₹{{ number_format((float) ($row['donation_amount'] ?? 0), 2) }}</td>
                                <td>{{ !empty($row['created_at']) ? \Carbon\Carbon::parse($row['created_at'])->format('d/m/Y h:i A') : '—' }}</td>
                                <td>@include('admin.partials.status-badge', ['status' => $paymentStatus])</td>
                                <td>
                                    @if (!empty($row['id']))
                                        <a href="{{ url('admin/donation/view/' . $row['id']) }}" class="btn btn-sm btn-icon btn-label-primary">
                                            <i class="icon-base ti tabler-eye"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No donations found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('admin_theme/assets/vendor/libs/chartjs/chartjs.js') }}"></script>
<script>
    const chartData = @json($charts);
    const AMOUNT_COLOR = '#0808bb';
    const COUNT_COLOR = '#28a745';
    let donationChart = null;

    function getChartDataset(tab) {
        const rows = chartData[tab] || [];
        return {
            labels: rows.map(r => r.label),
            amounts: rows.map(r => Number(r.amount || 0)),
            counts: rows.map(r => Number(r.count || 0)),
        };
    }

    function formatAmount(value) {
        return '₹' + Number(value || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function updateChartSummary(dataset) {
        const totalAmount = dataset.amounts.reduce((sum, value) => sum + value, 0);
        const totalCount = dataset.counts.reduce((sum, value) => sum + value, 0);
        document.getElementById('chart-total-amount').textContent = formatAmount(totalAmount);
        document.getElementById('chart-total-count').textContent = Number(totalCount).toLocaleString('en-IN');
        document.getElementById('chart-empty-state').classList.toggle('d-none', totalAmount > 0 || totalCount > 0);
    }

    function renderChart(tab) {
        const dataset = getChartDataset(tab);
        const ctx = document.getElementById('donationChart');

        document.querySelectorAll('#chart-tabs .nav-link').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.chartTab === tab);
        });

        updateChartSummary(dataset);

        if (donationChart) {
            donationChart.destroy();
        }

        donationChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: dataset.labels,
                datasets: [
                    {
                        type: 'bar',
                        label: 'Donation Count',
                        data: dataset.counts,
                        backgroundColor: COUNT_COLOR,
                        borderRadius: 4,
                        yAxisID: 'yCount',
                        order: 2,
                    },
                    {
                        type: 'line',
                        label: 'Donation Amount',
                        data: dataset.amounts,
                        borderColor: AMOUNT_COLOR,
                        backgroundColor: 'rgba(8, 8, 187, 0.15)',
                        fill: true,
                        tension: 0.3,
                        pointRadius: 0,
                        pointHoverRadius: 5,
                        yAxisID: 'yAmount',
                        order: 1,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: true, position: 'bottom' },
                    tooltip: {
                        callbacks: {
                            label(context) {
                                if (context.dataset.yAxisID === 'yAmount') {
                                    return `${context.dataset.label}: ${formatAmount(context.parsed.y)}`;
                                }
                                return `${context.dataset.label}: ${Number(context.parsed.y).toLocaleString('en-IN')}`;
                            }
                        }
                    }
                },
                scales: {
                    yAmount: {
                        type: 'linear',
                        position: 'left',
                        title: { display: true, text: 'Amount (₹)' },
                        ticks: {
                            callback(value) {
                                return '₹' + Number(value).toLocaleString('en-IN');
                            }
                        }
                    },
                    yCount: {
                        type: 'linear',
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        title: { display: true, text: 'Count' },
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    }

    document.querySelectorAll('#chart-tabs [data-chart-tab]').forEach(btn => {
        btn.addEventListener('click', function() {
            renderChart(this.dataset.chartTab);
        });
    });

    renderChart('today');
</script>
@endsection
