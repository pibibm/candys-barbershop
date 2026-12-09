@extends('layouts.admin')
@section('title', 'Laporan & Analitik')

@section('content')
<div class="container-fluid p-0">
    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-eyebrow">PERFORMA BISNIS • CANGGU STATION</div>
            <h2 class="page-heading mb-0">Laporan &amp; Analitik</h2>
        </div>
        <form method="GET" action="{{ route('admin.reports.index') }}" class="d-flex gap-2">
            <select name="period" class="form-select" onchange="this.form.submit()">
                <option value="7d" {{ $period === '7d' ? 'selected' : '' }}>7 Hari Terakhir</option>
                <option value="30d" {{ $period === '30d' ? 'selected' : '' }}>Bulan Ini ({{ now()->translatedFormat('M Y') }})</option>
                <option value="year" {{ $period === 'year' ? 'selected' : '' }}>Tahun Ini ({{ now()->year }})</option>
            </select>
            <a href="{{ route('admin.reports.index', ['period' => $period, 'export' => 'csv']) }}" class="btn btn-navy text-nowrap">
                Export Laporan
            </a>
        </form>
    </div>

    {{-- Baris Grafik --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="stat-card h-100">
                <h6 class="page-heading mb-3">Tren Pendapatan &amp; Reservasi ({{ $periodLabel }})</h6>
                <div class="chart-container">
                    <canvas id="revenueTrendChart"
                        data-labels='@json($dailyLabels)'
                        data-revenues='@json($dailyRevenues)'
                        data-counts='@json($dailyCounts)'>
                    </canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="stat-card h-100">
                <h6 class="page-heading mb-3">Kategori Layanan Terlaris</h6>
                @if(empty($categoryLabels))
                    <div class="chart-placeholder">
                        <span>Belum ada data reservasi pada periode ini</span>
                    </div>
                @else
                    <div class="chart-container">
                        <canvas id="categoryChart"
                            data-labels='@json($categoryLabels)'
                            data-counts='@json($categoryCounts)'>
                        </canvas>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Tabel Performa Barber --}}
    <div class="table-card">
        <div class="p-3 border-bottom">
            <h6 class="page-heading mb-0">Performa Barber &amp; Stilis</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Barber</th>
                        <th>Total Pelanggan</th>
                        <th>Layanan Favorit</th>
                        <th>Kontribusi Omzet</th>
                        <th>Target Periode</th>
                    </tr>
                </thead>
                <tbody>
                    @if($barberStats->isEmpty())
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada data barber terdaftar.
                            </td>
                        </tr>
                    @else
                        @foreach($barberStats as $stat)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="barber-avatar-placeholder">{{ strtoupper(substr($stat['name'], 0, 1)) }}</div>
                                        <span class="fw-semibold">{{ $stat['name'] }}</span>
                                    </div>
                                </td>
                                <td>{{ $stat['clients'] }} Klien</td>
                                <td>{{ $stat['top_service'] }}</td>
                                <td class="fw-semibold">Rp {{ number_format($stat['revenue'], 0, ',', '.') }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress progress-thin">
                                            <div class="progress-bar bg-warning js-progress-bar" role="progressbar" data-progress="{{ $stat['progress'] }}"></div>
                                        </div>
                                        <small class="fw-semibold">{{ $stat['progress'] }}%</small>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.querySelectorAll('.js-progress-bar').forEach(bar => {
        bar.style.width = bar.dataset.progress + '%';
    });

    const trendCtx = document.getElementById('revenueTrendChart');
    if (trendCtx) {
        const dailyLabels   = JSON.parse(trendCtx.dataset.labels || '[]');
        const dailyRevenues = JSON.parse(trendCtx.dataset.revenues || '[]');
        const dailyCounts   = JSON.parse(trendCtx.dataset.counts || '[]');

        new Chart(trendCtx, {
            type: 'bar',
            data: {
                labels: dailyLabels,
                datasets: [
                    {
                        label: 'Pendapatan (Rp)',
                        data: dailyRevenues,
                        backgroundColor: 'rgba(15, 30, 84, 0.85)',
                        borderRadius: 4,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Jumlah Booking',
                        data: dailyCounts,
                        type: 'line',
                        borderColor: '#f59e0b',
                        backgroundColor: '#f59e0b',
                        tension: 0.3,
                        yAxisID: 'y1',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        position: 'left',
                    },
                    y1: {
                        beginAtZero: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    }

    const catCtx = document.getElementById('categoryChart');
    if (catCtx) {
        const categoryLabels = JSON.parse(catCtx.dataset.labels || '[]');
        const categoryCounts = JSON.parse(catCtx.dataset.counts || '[]');

        if (categoryLabels.length > 0) {
            new Chart(catCtx, {
                type: 'doughnut',
                data: {
                    labels: categoryLabels,
                    datasets: [{
                        data: categoryCounts,
                        backgroundColor: ['#0f1e54', '#f59e0b', '#10b981', '#3b82f6', '#8b5cf6'],
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                }
            });
        }
    }
</script>
@endsection