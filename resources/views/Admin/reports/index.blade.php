@extends('layouts.admin')

@section('content')
<div class="container-fluid p-0">
    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-eyebrow">PERFORMA BISNIS • CANGGU STATION</div>
            <h2 class="page-heading mb-0">Laporan &amp; Analitik</h2>
        </div>
        <div class="d-flex gap-2">
            <select class="form-select">
                <option value="7d">7 Hari Terakhir</option>
                <option value="30d" selected>Bulan Ini (Nov 2026)</option>
                <option value="year">Tahun Ini</option>
            </select>
            <button type="button" class="btn btn-navy">Export Laporan</button>
        </div>
    </div>

    {{-- Baris Grafik --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="stat-card h-100">
                <h6 class="page-heading mb-3">Tren Pendapatan &amp; Reservasi Harian</h6>
                <div class="chart-placeholder">
                    <span>Area Grafik Garis / Batang (Chart.js)</span>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="stat-card h-100">
                <h6 class="page-heading mb-3">Kategori Layanan Terlaris</h6>
                <div class="chart-placeholder">
                    <span>Area Grafik Donat (Haircut, Treatment, Package)</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Performa Barber --}}
    <div class="table-card">
        <div class="p-3 border-bottom">
            <h6 class="page-heading mb-0">Performa Barber &amp; Stilis</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nama Barber</th>
                        <th>Total Pelanggan</th>
                        <th>Layanan Favorit</th>
                        <th>Kontribusi Omzet</th>
                        <th>Target Bulanan</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $barberStats = [
                            ['name' => 'Ryan', 'clients' => 68, 'top_service' => 'Signature Cut', 'revenue' => 'Rp 5.100.000', 'progress' => 85],
                            ['name' => 'Eka', 'clients' => 54, 'top_service' => 'Hair Colouring', 'revenue' => 'Rp 4.350.000', 'progress' => 72],
                            ['name' => 'Dinar', 'clients' => 45, 'top_service' => 'Cut + Beard', 'revenue' => 'Rp 3.000.000', 'progress' => 60],
                        ];
                    @endphp

                    @foreach($barberStats as $stat)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="barber-avatar-placeholder">{{ substr($stat['name'], 0, 1) }}</div>
                                <span class="fw-semibold">{{ $stat['name'] }}</span>
                            </div>
                        </td>
                        <td>{{ $stat['clients'] }} Klien</td>
                        <td>{{ $stat['top_service'] }}</td>
                        <td class="fw-semibold">{{ $stat['revenue'] }}</td>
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
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.js-progress-bar').forEach(bar => {
        bar.style.width = bar.dataset.progress + '%';
    });
</script>
@endsection