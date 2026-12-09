@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <small class="text-uppercase text-muted fw-bold">Canggu Batu Bolong Station • Operasional Live</small>
        <h3 class="fw-bold mb-0">Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}!</h3>
    </div>
    <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex gap-2">
        <input type="date" name="date" value="{{ $tanggal }}" class="form-control">
        <button type="submit" class="btn btn-navy">Filter</button>
    </form>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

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
            @if($barberStats->isEmpty())
                <p class="text-muted small text-center py-4 mb-0">Belum ada data barber terdaftar.</p>
            @else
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
            @endif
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
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($bookingTerdekat->isEmpty())
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada jadwal booking pada tanggal ini.</td>
                            </tr>
                        @else
                            @foreach($bookingTerdekat as $b)
                                @php
                                    $statusConfig = match($b->status) {
                                        'confirmed' => ['class' => 'primary', 'label' => 'Dikonfirmasi'],
                                        'cancelled' => ['class' => 'secondary', 'label' => 'Dibatalkan'],
                                        'rejected'  => ['class' => 'danger', 'label' => 'Ditolak'],
                                        default     => ['class' => 'warning text-dark', 'label' => 'Pending'],
                                    };
                                @endphp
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
                                        <span class="badge bg-{{ $statusConfig['class'] }}">{{ $statusConfig['label'] }}</span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            @if($b->status === 'pending')
                                                <form action="{{ route('admin.bookings.status', $b->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="confirmed">
                                                    <button type="submit" class="btn btn-navy btn-sm">Konfirmasi</button>
                                                </form>
                                                <form action="{{ route('admin.bookings.status', $b->id) }}" method="POST" class="d-inline ms-1">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Tolak reservasi ini?')">Tolak</button>
                                                </form>
                                            @elseif($b->status === 'confirmed')
                                                <form action="{{ route('admin.bookings.status', $b->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="cancelled">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Batalkan reservasi ini?')">Batalkan</button>
                                                </form>
                                            @endif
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
</div>
@endsection