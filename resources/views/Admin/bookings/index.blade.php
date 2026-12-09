@extends('layouts.admin')
@section('title', 'Manajemen Reservasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <small class="text-uppercase text-muted fw-bold">Operasional Booking • Canggu Station</small>
        <h3 class="fw-bold mb-0">Manajemen Reservasi</h3>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Filter & Pencarian -->
<div class="stat-card mb-4">
    <form method="GET" action="{{ route('admin.bookings.index') }}" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Cari Pelanggan / Barber / ID</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nama customer atau barber...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Tanggal Booking</label>
            <input type="date" name="date" value="{{ request('date') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Status Reservasi</label>
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-navy">
                <i class="bi bi-funnel me-1"></i> Filter
            </button>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<!-- Tabel Daftar Reservasi -->
<div class="stat-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Jadwal (WITA)</th>
                    <th>Customer</th>
                    <th>Barber &amp; Layanan</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if($bookings->isEmpty())
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada data reservasi yang ditemukan.</td>
                    </tr>
                @else
                    @foreach($bookings as $b)
                        <tr>
                            <td class="fw-bold text-primary">
                                #CB-{{ str_pad($b->id, 4, '0', STR_PAD_LEFT) }}
                            </td>
                            <td>
                                <div class="fw-semibold">{{ \Carbon\Carbon::parse($b->booking_date)->format('d M Y') }}</div>
                                <div class="text-muted">{{ substr($b->booking_time, 0, 5) }} WITA</div>
                            </td>
                            <td class="fw-semibold">{{ $b->customer_name }}</td>
                            <td>
                                <div><i class="bi bi-scissors text-warning me-1"></i>{{ $b->barber_name }}</div>
                                <div class="text-muted">{{ $b->service_name }} • <span class="text-success fw-semibold">Rp {{ number_format($b->service_price, 0, ',', '.') }}</span></div>
                            </td>
                            <td>
                                @if($b->payment_method)
                                    <span class="badge bg-light text-dark border">
                                        {{ $b->payment_method }}
                                    </span>

                                    <span class="badge bg-{{ in_array($b->payment_status, ['paid', 'settlement', 'capture']) ? 'success' : 'warning text-dark' }}">
                                        {{ $b->payment_status ?? 'pending' }}
                                    </span>

                                    @if($b->order_id)
                                        <div class="small text-muted mt-1">
                                            Order: {{ $b->order_id }}
                                        </div>
                                    @endif
                                @else
                                    <span class="text-muted fst-italic">Belum bayar</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusConfig = match($b->status) {
                                        'confirmed' => ['class' => 'primary', 'label' => 'Dikonfirmasi'],
                                        'cancelled' => ['class' => 'secondary', 'label' => 'Dibatalkan'],
                                        'rejected'  => ['class' => 'danger', 'label' => 'Ditolak'],
                                        default     => ['class' => 'warning text-dark', 'label' => 'Pending'],
                                    };
                                @endphp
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
                                    @endif

                                    @if($b->status === 'confirmed')
                                        <form action="{{ route('admin.bookings.status', $b->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Batalkan reservasi yang sudah dikonfirmasi ini?')">Batalkan</button>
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

    <div class="mt-3">
        {{ $bookings->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection