@extends('layouts.admin')
@section('title', 'Refund & Finansial')

@section('content')
<div class="container-fluid p-4">
    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-eyebrow">KEUANGAN &amp; TRANSAKSI • CANGGU STATION</div>
            <h2 class="page-heading mb-0">Refund &amp; Finansial</h2>
        </div>
        <form method="GET" action="{{ route('admin.finances.index') }}" class="d-flex gap-2">
            <input type="month" name="month" class="form-control" value="{{ $selectedMonth }}" onchange="this.form.submit()">
            @if(request()->filled('month'))
                <a href="{{ route('admin.finances.index') }}" class="btn btn-outline-secondary">Bulan Ini</a>
            @endif
        </form>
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

    {{-- Kartu Ringkasan Keuangan --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <small class="text-muted fw-semibold">PENDAPATAN KOTOR</small>
                <h4 class="page-heading mt-1 mb-0">Rp {{ number_format($pendapatanKotor, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <small class="text-muted fw-semibold">MENUNGGU PEMBAYARAN</small>
                <h4 class="text-warning fw-bold mt-1 mb-0">Rp {{ number_format($menungguPembayaran, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <small class="text-muted fw-semibold">TOTAL REFUND</small>
                <h4 class="text-danger fw-bold mt-1 mb-0">Rp {{ number_format($totalRefund, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <small class="text-muted fw-semibold">PENDAPATAN BERSIH</small>
                <h4 class="text-success fw-bold mt-1 mb-0">Rp {{ number_format($pendapatanBersih, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>

    {{-- Tab Transaksi & Refund --}}
    <div class="table-card">
        <ul class="nav nav-tabs admin-tabs px-3 pt-2" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabTransactions" type="button">
                    Transaksi Masuk <span class="badge bg-secondary ms-1">{{ $transactions->count() }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabRefunds" type="button">
                    Permintaan Refund
                    @if($pendingRefundCount > 0)
                        <span class="badge bg-danger ms-1">{{ $pendingRefundCount }}</span>
                    @endif
                </button>
            </li>
        </ul>

        <div class="tab-content">
            {{-- Tab 1: Transaksi Masuk --}}
            <div class="tab-pane fade show active" id="tabTransactions">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID Booking</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th>Metode</th>
                                <th>Nominal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($transactions->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Belum ada transaksi pembayaran pada bulan ini.
                                    </td>
                                </tr>
                            @else
                                @foreach($transactions as $trx)
                                    @php
                                        $payBadge = match(true) {
                                            in_array($trx->status, ['paid', 'settlement', 'capture']) => ['class' => 'badge-soft-success', 'label' => 'Lunas'],
                                            $trx->status === 'refunded' => ['class' => 'badge-soft-danger', 'label' => 'Refunded'],
                                            in_array($trx->status, ['expire', 'cancel', 'deny', 'failed']) => ['class' => 'badge-soft-muted', 'label' => ucfirst($trx->status)],
                                            default => ['class' => 'badge-soft-warning', 'label' => 'Pending'],
                                        };
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold text-primary">
                                            #CB-{{ str_pad($trx->booking_id, 4, '0', STR_PAD_LEFT) }}
                                            @if($trx->order_id)
                                                <div class="small text-muted fw-normal">{{ $trx->order_id }}</div>
                                            @endif
                                        </td>
                                        <td>{{ $trx->booking->customer_name ?? '-' }}</td>
                                        <td>
                                            {{ $trx->booking->service->name ?? 'Layanan' }}
                                            @if($trx->booking?->barber)
                                                <span class="text-muted">({{ $trx->booking->barber->name }})</span>
                                            @endif
                                        </td>
                                        <td>{{ strtoupper($trx->payment_type ?? $trx->payment_method ?? 'QRIS') }}</td>
                                        <td class="fw-semibold">Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                                        <td><span class="badge {{ $payBadge['class'] }}">{{ $payBadge['label'] }}</span></td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tab 2: Permintaan Refund --}}
            <div class="tab-pane fade" id="tabRefunds">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID Booking</th>
                                <th>Pelanggan</th>
                                <th>Status Booking</th>
                                <th>Nominal Refund</th>
                                <th>Status Refund</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($refundRequests->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Tidak ada permintaan refund pada bulan ini.
                                    </td>
                                </tr>
                            @else
                                @foreach($refundRequests as $ref)
                                    <tr>
                                        <td class="fw-semibold text-primary">#CB-{{ str_pad($ref->booking_id, 4, '0', STR_PAD_LEFT) }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $ref->booking->customer_name ?? '-' }}</div>
                                            <small class="text-muted">{{ $ref->booking->service->name ?? '' }}</small>
                                        </td>
                                        <td>
                                            <span class="badge badge-soft-muted">
                                                {{ $ref->booking?->status === 'rejected' ? 'Booking Ditolak' : 'Booking Dibatalkan' }}
                                            </span>
                                        </td>
                                        <td class="fw-semibold text-danger">Rp {{ number_format($ref->amount, 0, ',', '.') }}</td>
                                        <td>
                                            @if($ref->status === 'refunded')
                                                <span class="badge badge-soft-success">Selesai Direfund</span>
                                            @else
                                                <span class="badge badge-soft-danger">Menunggu Proses</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            @if($ref->status === 'refunded')
                                                @if($ref->payment_proof)
                                                    <a href="{{ asset('storage/' . $ref->payment_proof) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                        Lihat Bukti
                                                    </a>
                                                @else
                                                    <span class="text-muted small">Selesai</span>
                                                @endif
                                            @else
                                                <button type="button" class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#processRefundModal_{{ $ref->id }}">
                                                    Proses Refund
                                                </button>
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
    </div>
</div>

{{-- Modal Konfirmasi Refund per Transaksi --}}
@foreach($refundRequests as $ref)
    @if($ref->status !== 'refunded')
        <div class="modal fade" id="processRefundModal_{{ $ref->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title page-heading">Proses Refund #CB-{{ str_pad($ref->booking_id, 4, '0', STR_PAD_LEFT) }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.finances.update', $ref->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nominal Dikembalikan</label>
                                <input type="text" class="form-control" value="Rp {{ number_format($ref->amount, 0, ',', '.') }}" readonly>
                            </div>
                            <div class="mb-0">
                                <label class="form-label fw-semibold">Upload Bukti Transfer Refund (Opsional)</label>
                                <input type="file" name="payment_proof" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                                <small class="text-muted">Format JPG, PNG, atau PDF maksimal 2MB.</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-navy">Konfirmasi Selesai</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach
@endsection