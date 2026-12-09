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
                <a href="{{ route('admin.shifts.index', ['week' => $prevWeek]) }}" class="btn btn-sm btn-light">&larr;</a>
                <span class="btn btn-sm btn-light disabled text-dark fw-semibold">
                    {{ $startOfWeek->translatedFormat('d M') }} – {{ $endOfWeek->translatedFormat('d M Y') }}
                </span>
                <a href="{{ route('admin.shifts.index', ['week' => $nextWeek]) }}" class="btn btn-sm btn-light">&rarr;</a>
            </div>
            <button type="button" class="btn btn-navy" onclick="openShiftModal()">
                + Atur Jadwal Shift
            </button>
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

    {{-- Keterangan Shift --}}
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3 small text-muted">
        <span class="fw-semibold text-dark me-1">Keterangan Shift:</span>
        <span class="badge badge-soft-info px-3 py-2">Pagi (10:00 - 18:00)</span>
        <span class="badge badge-soft-warning px-3 py-2">Siang (13:00 - 21:00)</span>
        <span class="badge badge-soft-success px-3 py-2">Full Day (10:00 - 21:00)</span>
        <span class="badge badge-soft-muted px-3 py-2">Libur / Off</span>
    </div>

    @php
        $dayNames = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $shiftMeta = [
            'pagi'  => ['class' => 'badge-soft-info',    'label' => '10:00 - 18:00'],
            'siang' => ['class' => 'badge-soft-warning', 'label' => '13:00 - 21:00'],
            'full'  => ['class' => 'badge-soft-success', 'label' => '10:00 - 21:00'],
            'off'   => ['class' => 'badge-soft-muted',   'label' => 'Libur / Off'],
        ];
    @endphp

    {{-- Tabel Jadwal Mingguan --}}
    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Barber &amp; Stilis</th>
                        @foreach($weekDates as $idx => $date)
                            <th class="text-center {{ $date->isToday() ? 'table-warning' : '' }}">
                                {{ $dayNames[$idx] }} ({{ $date->format('d') }})
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @if($barbers->isEmpty())
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada data barber. Silakan tambahkan barber terlebih dahulu di menu Barber &amp; Stylist.
                            </td>
                        </tr>
                    @else
                        @foreach($barbers as $barber)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="barber-avatar-placeholder">{{ strtoupper(substr($barber->name, 0, 1)) }}</div>
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $barber->name }}</div>
                                            <small class="text-muted">Barber</small>
                                        </div>
                                    </div>
                                </td>
                                @foreach($weekDates as $date)
                                    @php
                                        $dateStr = $date->toDateString();
                                        $key = $barber->id . '_' . $dateStr;
                                        $existingShift = isset($shifts[$key]) ? $shifts[$key]->first() : null;
                                        $type = $existingShift ? $existingShift->shift_type : null;
                                    @endphp
                                    <td class="text-center {{ $date->isToday() ? 'table-warning' : '' }}">
                                        @if($type && isset($shiftMeta[$type]))
                                            <button type="button"
                                                class="btn btn-sm w-100 fw-semibold {{ $shiftMeta[$type]['class'] }}"
                                                data-barber-id="{{ $barber->id }}"
                                                data-date="{{ $dateStr }}"
                                                data-type="{{ $type }}"
                                                onclick="openShiftModal(this.dataset.barberId, this.dataset.date, this.dataset.type)">
                                                {{ $shiftMeta[$type]['label'] }}
                                            </button>
                                        @else
                                            <button type="button"
                                                class="btn btn-sm btn-outline-secondary w-100"
                                                data-barber-id="{{ $barber->id }}"
                                                data-date="{{ $dateStr }}"
                                                data-type="pagi"
                                                onclick="openShiftModal(this.dataset.barberId, this.dataset.date, this.dataset.type)">
                                                + Set Shift
                                            </button>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    @endif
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
                        <select id="modalBarber" name="barber_id" class="form-select" required>
                            @foreach($barbers as $barber)
                                <option value="{{ $barber->id }}">{{ $barber->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="modalDate" class="form-label fw-semibold">Tanggal</label>
                        <input type="date" id="modalDate" name="shift_date" class="form-control" value="{{ now()->toDateString() }}" required>
                    </div>

                    <div class="mb-0">
                        <label for="modalShiftType" class="form-label fw-semibold">Tipe Shift</label>
                        <select id="modalShiftType" name="shift_type" class="form-select" required>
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
    function openShiftModal(barberId = '', date = '{{ now()->toDateString() }}', type = 'pagi') {
        const barberSelect = document.getElementById('modalBarber');
        if (barberId) {
            barberSelect.value = barberId;
        }
        document.getElementById('modalDate').value = date;
        document.getElementById('modalShiftType').value = type;
        const shiftModal = new bootstrap.Modal(document.getElementById('shiftModal'));
        shiftModal.show();
    }
</script>
@endsection