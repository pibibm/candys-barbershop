@extends('layouts.admin')

@section('content')
<div class="container-fluid p-0">
    {{-- Header Halaman --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-eyebrow">OPERASIONAL TIM • CANGGU STATION</div>
            <h2 class="page-heading mb-0">Jadwal Shift Barber</h2>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="btn-group bg-white border rounded">
                <button type="button" class="btn btn-sm btn-light">&larr;</button>
                <span class="btn btn-sm btn-light disabled text-dark fw-semibold">23 Nov – 29 Nov 2026</span>
                <button type="button" class="btn btn-sm btn-light">&rarr;</button>
            </div>
            <button type="button" class="btn btn-navy" onclick="openShiftModal()">
                + Atur Jadwal Shift
            </button>
        </div>
    </div>

    {{-- Keterangan Shift --}}
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3 small text-muted">
        <span class="fw-semibold text-dark me-1">Keterangan Shift:</span>
        <span class="badge badge-soft-info px-3 py-2">Pagi (10:00 - 18:00)</span>
        <span class="badge badge-soft-warning px-3 py-2">Siang (13:00 - 21:00)</span>
        <span class="badge badge-soft-success px-3 py-2">Full Day (10:00 - 21:00)</span>
        <span class="badge badge-soft-muted px-3 py-2">Libur / Off</span>
    </div>

    {{-- Tabel Jadwal Mingguan --}}
    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Barber &amp; Stilis</th>
                        <th class="text-center">Senin (23)</th>
                        <th class="text-center">Selasa (24)</th>
                        <th class="text-center">Rabu (25)</th>
                        <th class="text-center table-warning">Kamis (26)</th>
                        <th class="text-center">Jumat (27)</th>
                        <th class="text-center">Sabtu (28)</th>
                        <th class="text-center">Minggu (29)</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $dummyShifts = [
                            [
                                'name' => 'Ryan', 'role' => 'Senior Barber',
                                'days' => [
                                    ['type' => 'pagi', 'label' => '10:00 - 18:00'],
                                    ['type' => 'pagi', 'label' => '10:00 - 18:00'],
                                    ['type' => 'off',  'label' => 'Libur / Off'],
                                    ['type' => 'siang', 'label' => '13:00 - 21:00'],
                                    ['type' => 'siang', 'label' => '13:00 - 21:00'],
                                    ['type' => 'full', 'label' => '10:00 - 21:00'],
                                    ['type' => 'full', 'label' => '10:00 - 21:00'],
                                ]
                            ],
                            [
                                'name' => 'Eka', 'role' => 'Stylist & Colourist',
                                'days' => [
                                    ['type' => 'siang', 'label' => '13:00 - 21:00'],
                                    ['type' => 'off',  'label' => 'Libur / Off'],
                                    ['type' => 'pagi', 'label' => '10:00 - 18:00'],
                                    ['type' => 'pagi', 'label' => '10:00 - 18:00'],
                                    ['type' => 'full', 'label' => '10:00 - 21:00'],
                                    ['type' => 'full', 'label' => '10:00 - 21:00'],
                                    ['type' => 'siang', 'label' => '13:00 - 21:00'],
                                ]
                            ],
                            [
                                'name' => 'Dinar', 'role' => 'Grooming Specialist',
                                'days' => [
                                    ['type' => 'off',  'label' => 'Libur / Off'],
                                    ['type' => 'siang', 'label' => '13:00 - 21:00'],
                                    ['type' => 'siang', 'label' => '13:00 - 21:00'],
                                    ['type' => 'pagi', 'label' => '10:00 - 18:00'],
                                    ['type' => 'pagi', 'label' => '10:00 - 18:00'],
                                    ['type' => 'full', 'label' => '10:00 - 21:00'],
                                    ['type' => 'full', 'label' => '10:00 - 21:00'],
                                ]
                            ]
                        ];

                        $badgeMap = [
                            'pagi'  => 'badge-soft-info',
                            'siang' => 'badge-soft-warning',
                            'full'  => 'badge-soft-success',
                            'off'   => 'badge-soft-muted',
                        ];
                    @endphp

                    @foreach($dummyShifts as $barber)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="barber-avatar-placeholder">{{ substr($barber['name'], 0, 1) }}</div>
                                <div>
                                    <div class="fw-semibold text-dark">{{ $barber['name'] }}</div>
                                    <small class="text-muted">{{ $barber['role'] }}</small>
                                </div>
                            </div>
                        </td>
                        @foreach($barber['days'] as $index => $shift)
                        <td class="text-center {{ $index === 3 ? 'table-warning' : '' }}">
                            <button type="button"
                                class="btn btn-sm w-100 fw-semibold {{ $badgeMap[$shift['type']] }}"
                                data-barber="{{ $barber['name'] }}"
                                data-type="{{ $shift['type'] }}"
                                onclick="openShiftModal(this.dataset.barber, this.dataset.type)">
                                {{ $shift['label'] }}
                            </button>
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Atur Shift (Bootstrap 5) --}}
<div class="modal fade" id="shiftModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title page-heading">Atur Jadwal Shift</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('admin.shifts.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="modalBarber" class="form-label fw-semibold">Pilih Barber</label>
                        <select id="modalBarber" name="barber_name" class="form-select">
                            <option value="Ryan">Ryan</option>
                            <option value="Eka">Eka</option>
                            <option value="Dinar">Dinar</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="modalDate" class="form-label fw-semibold">Tanggal</label>
                        <input type="date" id="modalDate" name="shift_date" class="form-control" value="2026-11-26">
                    </div>

                    <div class="mb-0">
                        <label for="modalShiftType" class="form-label fw-semibold">Tipe Shift</label>
                        <select id="modalShiftType" name="shift_type" class="form-select">
                            <option value="pagi">Shift Pagi (10:00 - 18:00)</option>
                            <option value="siang">Shift Siang (13:00 - 21:00)</option>
                            <option value="full">Full Day (10:00 - 21:00)</option>
                            <option value="off">Libur / Off</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-navy">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openShiftModal(barber = 'Ryan', type = 'pagi') {
        document.getElementById('modalBarber').value = barber;
        document.getElementById('modalShiftType').value = type;
        const shiftModal = new bootstrap.Modal(document.getElementById('shiftModal'));
        shiftModal.show();
    }
</script>
@endsection