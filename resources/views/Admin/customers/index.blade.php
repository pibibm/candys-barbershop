@extends('layouts.admin')
@section('title', 'Data Pelanggan')

@section('content')
<div class="container-fluid p-4">
    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-eyebrow">DATABASE KLIEN • CANGGU STATION</div>
            <h2 class="page-heading mb-0">Data Pelanggan</h2>
        </div>
        <form method="GET" action="{{ route('admin.customers.index') }}" class="d-flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama atau email...">
            <select name="type" class="form-select" onchange="this.form.submit()">
                <option value="all" {{ request('type', 'all') === 'all' ? 'selected' : '' }}>Semua Tipe</option>
                <option value="member" {{ request('type') === 'member' ? 'selected' : '' }}>Member Terdaftar</option>
                <option value="guest" {{ request('type') === 'guest' ? 'selected' : '' }}>Guest Booking</option>
            </select>
            <button type="submit" class="btn btn-navy">Cari</button>
            @if(request()->filled('search') || (request()->filled('type') && request('type') !== 'all'))
                <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>

    {{-- Ringkasan Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <small class="text-muted fw-semibold">TOTAL PELANGGAN</small>
                <h3 class="page-heading mt-1 mb-0">{{ $totalPelanggan }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <small class="text-muted fw-semibold">MEMBER TERDAFTAR</small>
                <h3 class="page-heading mt-1 mb-0">{{ $memberTerdaftar }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <small class="text-muted fw-semibold">REPEAT CUSTOMER</small>
                <h3 class="page-heading mt-1 mb-0">{{ $repeatPercentage }}%</h3>
            </div>
        </div>
    </div>

    {{-- Tabel Pelanggan --}}
    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>Status Akun</th>
                        <th>Total Booking</th>
                        <th>Layanan Terakhir</th>
                        <th>Kunjungan Terakhir</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if($filteredCustomers->isEmpty())
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data pelanggan yang ditemukan.
                            </td>
                        </tr>
                    @else
                        @foreach($filteredCustomers as $cust)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="barber-avatar-placeholder">{{ strtoupper(substr($cust['name'], 0, 1)) }}</div>
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $cust['name'] }}</div>
                                            <small class="text-muted">{{ $cust['email'] }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill {{ $cust['type'] === 'Member' ? 'badge-soft-info' : 'badge-soft-muted' }}">
                                        {{ $cust['type'] }}
                                    </span>
                                </td>
                                <td class="fw-semibold">{{ $cust['total'] }}x Kunjungan</td>
                                <td>{{ $cust['last_service'] }}</td>
                                <td>
                                    {{ $cust['last_date'] ? \Carbon\Carbon::parse($cust['last_date'])->format('d M Y') : '-' }}
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#customerHistoryModal_{{ $cust['key'] }}">
                                        Riwayat
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Riwayat per Pelanggan --}}
@foreach($filteredCustomers as $cust)
    <div class="modal fade" id="customerHistoryModal_{{ $cust['key'] }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title page-heading">Riwayat Reservasi — {{ $cust['name'] }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if($cust['bookings']->isEmpty())
                        <p class="text-muted text-center mb-0 py-3">Pelanggan ini belum memiliki riwayat reservasi.</p>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach($cust['bookings'] as $booking)
                                @php
                                    $statusBadge = match($booking->status) {
                                        'confirmed' => ['class' => 'badge-soft-success', 'label' => 'Dikonfirmasi'],
                                        'cancelled' => ['class' => 'badge-soft-muted',   'label' => 'Dibatalkan'],
                                        'rejected'  => ['class' => 'badge-soft-danger',  'label' => 'Ditolak'],
                                        default     => ['class' => 'badge-soft-warning', 'label' => 'Pending'],
                                    };
                                @endphp
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <div class="fw-semibold">{{ $booking->service->name ?? 'Layanan' }}</div>
                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                                            • {{ substr($booking->booking_time, 0, 5) }} WITA
                                            • Barber: {{ $booking->barber->name ?? '-' }}
                                        </small>
                                    </div>
                                    <span class="badge {{ $statusBadge['class'] }}">{{ $statusBadge['label'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection