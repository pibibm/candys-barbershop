@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <small class="text-uppercase text-muted fw-bold">Canggu Batu Bolong Station • Operasional Live</small>
        <h3 class="fw-bold mb-0">Selamat Datang, {{ auth()->user()->name ?? 'Dyah' }}!</h3>
    </div>
    <form method="GET" class="d-flex gap-2">
        <input type="date" name="date" value="{{ $tanggal }}" class="form-control">
        <button type="submit" class="btn btn-navy">Filter</button>
    </form>
</div>

<!-- 3 Kartu Statistik Utama -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="text-muted small fw-bold">TOTAL RESERVASI HARI INI</div>
            <div class="fs-2 fw-bold text-dark mt-1">{{ $totalReservasi }} <span class="fs-6 fw-normal text-muted">Slot</span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card border-warning">
            <div class="text-muted small fw-bold">PERLU TINDAKAN (KONFIRMASI)</div>
            <div class="fs-2 fw-bold text-warning mt-1">{{ $menungguKonfirmasi }} <span class="fs-6 fw-normal text-muted">Reservasi</span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="text-muted small fw-bold">GROSS PENDAPATAN (WITA)</div>
            <div class="fs-2 fw-bold text-success mt-1">Rp {{ number_format($grossPendapatan, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Rekap Per Barber -->
    <div class="col-lg-5">
        <div class="stat-card h-100">
            <h6 class="fw-bold mb-3">Booking per Barber (Hari Ini)</h6>
            @foreach($barberStats as $barber)
                @php $persen = min(100, ($barber->total_slot / 10) * 100); @endphp
                <div class="p-3 mb-3 rounded-3 border bg-light">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold">{{ $barber->name }}</span>
                        <span class="fw-bold text-primary">Rp {{ number_format($barber->omzet, 0, ',', '.') }}</span>
                    </div>
                    <div class="small text-muted mb-2">{{ $barber->total_slot }} / 10 Slot Terisi</div>
                    <progress class="w-100 progress-thin" value="{{ $persen }}" max="100"></progress>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Tabel Booking Terdekat -->
    <div class="col-lg-7">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Booking Terdekat &amp; Sedang Berjalan</h6>
                <a href="{{ route('admin.bookings.index') }}" class="small text-decoration-none fw-semibold">Lihat Semua &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th>Jam &amp; Kode</th>
                            <th>Customer</th>
                            <th>Barber</th>
                            <th>Layanan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($bookingTerdekat->isEmpty())
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada jadwal booking pada tanggal ini.</td>
                            </tr>
                        @else
                            @foreach($bookingTerdekat as $b)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ substr($b->booking_time, 0, 5) }} WITA</div>
                                        <span class="text-muted">#CB-{{ str_pad($b->id, 4, '0', STR_PAD_LEFT) }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $b->customer_name }}</div>
                                    </td>
                                    <td>{{ $b->barber_name }}</td>
                                    <td>
                                        <div>{{ $b->service_name }}</div>
                                        <div class="fw-semibold text-success">Rp {{ number_format($b->total_price, 0, ',', '.') }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $b->status == 'Dikonfirmasi' ? 'primary' : (in_array($b->status, ['pending', 'MenungguKonfirmasi']) ? 'warning text-dark' : ($b->status == 'Selesai' ? 'success' : 'secondary')) }}">
                                            {{ $b->status }}
                                        </span>
                                    </td>
                                    <td>
                                        @if(in_array($b->status, ['pending', 'MenungguKonfirmasi']))
                                            <form action="{{ route('admin.bookings.status', $b->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="Dikonfirmasi">
                                                <button class="btn btn-navy btn-sm">Konfirmasi</button>
                                            </form>
                                        @elseif($b->status == 'Dikonfirmasi')
                                            <form action="{{ route('admin.bookings.status', $b->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="Selesai">
                                                <button class="btn btn-success btn-sm">Selesai</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
    </div>
</div>
@endsection