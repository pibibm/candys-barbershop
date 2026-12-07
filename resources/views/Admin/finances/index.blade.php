@extends('layouts.admin')

@section('content')
<div class="container-fluid p-4">
    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-eyebrow">KEUANGAN & TRANSAKSI • CANGGU STATION</div>
            <h2 class="page-heading mb-0">Refund & Finansial</h2>
        </div>
        <div class="d-flex gap-2">
            <input type="month" class="form-control" value="2026-11">
        </div>
    </div>

    {{-- Kartu Ringkasan Keuangan --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <small class="text-muted fw-semibold">PENDAPATAN KOTOR</small>
                <h4 class="page-heading mt-1 mb-0">Rp 12.450.000</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <small class="text-muted fw-semibold">MENUNGGU PEMBAYARAN</small>
                <h4 class="text-warning fw-bold mt-1 mb-0">Rp 425.000</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <small class="text-muted fw-semibold">TOTAL REFUND</small>
                <h4 class="text-danger fw-bold mt-1 mb-0">Rp 150.000</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <small class="text-muted fw-semibold">PENDAPATAN BERSIH</small>
                <h4 class="text-success fw-bold mt-1 mb-0">Rp 12.300.000</h4>
            </div>
        </div>
    </div>

    {{-- Tab Transaksi & Refund --}}
    <div class="table-card">
        <ul class="nav nav-tabs admin-tabs px-3 pt-2" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabTransactions" type="button">
                    Transaksi Masuk
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabRefunds" type="button">
                    Permintaan Refund <span class="badge bg-danger ms-1">1</span>
                </button>
            </li>
        </ul>

        <div class="tab-content">
            {{-- Tab 1: Transaksi Masuk --}}
            <div class="tab-pane fade show active" id="tabTransactions">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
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
                            <tr>
                                <td class="fw-semibold">#BK-005</td>
                                <td>Dyah</td>
                                <td>Hair Colouring (Ryan)</td>
                                <td>QRIS</td>
                                <td class="fw-semibold">Rp 150.000</td>
                                <td><span class="badge badge-soft-warning">Pending</span></td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">#BK-004</td>
                                <td>Dyah</td>
                                <td>Basic Colouring (Ryan)</td>
                                <td>Transfer Bank</td>
                                <td class="fw-semibold">Rp 100.000</td>
                                <td><span class="badge badge-soft-success">Lunas</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tab 2: Permintaan Refund --}}
            <div class="tab-pane fade" id="tabRefunds">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID Booking</th>
                                <th>Pelanggan</th>
                                <th>Alasan Pembatalan</th>
                                <th>Nominal Refund</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-semibold">#BK-003</td>
                                <td>Dyah</td>
                                <td>Reschedule mendadak ke minggu depan</td>
                                <td class="fw-semibold text-danger">Rp 75.000</td>
                                <td><span class="badge badge-soft-danger">Menunggu Proses</span></td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#processRefundModal">
                                        Proses Refund
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Refund --}}
<div class="modal fade" id="processRefundModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title page-heading">Proses Pengembalian Dana</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form onsubmit="event.preventDefault();">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nominal Dikembalikan</label>
                        <input type="text" class="form-control" value="Rp 75.000" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Upload Bukti Transfer Refund</label>
                        <input type="file" class="form-control">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Catatan Admin</label>
                        <textarea class="form-control" rows="2" placeholder="Contoh: Dana telah ditransfer ke rekening BCA pelanggan"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-navy" data-bs-dismiss="modal">Konfirmasi Selesai</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection