@extends('layouts.admin')

@section('content')
<div class="container-fluid p-4">
    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-eyebrow">DATABASE KLIEN • CANGGU STATION</div>
            <h2 class="page-heading mb-0">Data Pelanggan</h2>
        </div>
        <div class="d-flex gap-2">
            <input type="text" class="form-control" placeholder="Cari nama atau email...">
            <select class="form-select">
                <option value="all">Semua Tipe</option>
                <option value="member">Member Terdaftar</option>
                <option value="guest">Guest Booking</option>
            </select>
        </div>
    </div>

    {{-- Ringkasan Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <small class="text-muted fw-semibold">TOTAL PELANGGAN</small>
                <h3 class="page-heading mt-1 mb-0">142</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <small class="text-muted fw-semibold">MEMBER TERDAFTAR</small>
                <h3 class="page-heading mt-1 mb-0">98</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <small class="text-muted fw-semibold">REPEAT CUSTOMER</small>
                <h3 class="page-heading mt-1 mb-0">64%</h3>
            </div>
        </div>
    </div>

    {{-- Tabel Pelanggan --}}
    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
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
                    @php
                        $dummyCustomers = [
                            ['name' => 'Dyah', 'email' => 'dyahpradnya58@gmail.com', 'type' => 'Member', 'total' => 5, 'last_service' => 'Hair Colouring', 'last_date' => '25 Nov 2026'],
                            ['name' => 'Bima Pratama', 'email' => '-', 'type' => 'Guest', 'total' => 2, 'last_service' => 'Signature Cut', 'last_date' => '24 Nov 2026'],
                            ['name' => 'Raka Wijaya', 'email' => 'raka.w@gmail.com', 'type' => 'Member', 'total' => 8, 'last_service' => 'Cut + Beard', 'last_date' => '22 Nov 2026'],
                        ];
                    @endphp

                    @foreach($dummyCustomers as $cust)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="barber-avatar-placeholder">{{ substr($cust['name'], 0, 1) }}</div>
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
                        <td>{{ $cust['last_date'] }}</td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#customerHistoryModal">
                                Riwayat
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Riwayat Pelanggan --}}
<div class="modal fade" id="customerHistoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title page-heading">Riwayat Reservasi — Dyah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <div class="fw-semibold">Hair Colouring</div>
                            <small class="text-muted">25 Nov 2026 • 19:00 • Barber: Ryan</small>
                        </div>
                        <span class="badge badge-soft-warning">Pending</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <div class="fw-semibold">Hair Spa</div>
                            <small class="text-muted">25 Nov 2026 • 15:00 • Barber: Ryan</small>
                        </div>
                        <span class="badge badge-soft-success">Selesai</span>
                    </li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection