@extends('layouts.app')

@section('title', 'Booking - Candy\'s Barbershop')

@section('content')

<div class="booking-page">
    <div class="container py-5">

        <div class="text-center mb-5">
            <h1 class="fw-bold">Book Your Appointment</h1>
            <p>Silakan lengkapi formulir untuk melakukan booking.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-7">

                <div class="card shadow-sm p-4">

                    {{-- Notifikasi Gagal Booking (Jadwal Bentrok / Barber Libur) --}}
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <div class="fw-bold">Booking Gagal</div>
                            <div>{{ session('error') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Notifikasi Validasi Form --}}
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <div class="fw-bold mb-1">Periksa kembali data booking kamu:</div>
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ url('/booking') }}" method="POST" id="customerBookingForm" data-shifts='@json($shifts ?? [])'>

                        @csrf

                        <!-- NAMA PELANGGAN -->
                        <div class="mb-3">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text"
                                   class="form-control @error('customer_name') is-invalid @enderror"
                                   name="customer_name"
                                   value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                                   placeholder="Masukkan nama lengkap"
                                   required>
                            @error('customer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- LAYANAN -->
                        <div class="mb-3">
                            <label class="form-label">Pilih Layanan</label>

                            <select class="form-select @error('service_id') is-invalid @enderror" name="service_id" required>
                                <option value="">Pilih layanan</option>

                                @foreach($services as $service)
                                    <option value="{{ $service->id }}"
                                        {{ (old('service_id') == $service->id || request('layanan') == $service->name) ? 'selected' : '' }}>
                                        {{ $service->name }} - Rp {{ number_format($service->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                            @error('service_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- BARBER -->
                        <div class="mb-3">
                            <label class="form-label">Pilih Barber</label>
                            <select class="form-select @error('barber_id') is-invalid @enderror" name="barber_id" id="bookingBarberSelect" required>
                                <option value="">Pilih barber</option>

                                @foreach($barbers as $barber)
                                    <option value="{{ $barber->id }}"
                                        {{ (old('barber_id') == $barber->id || request('barber') == $barber->name) ? 'selected' : '' }}>
                                        {{ $barber->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('barber_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- TANGGAL -->
                        <div class="mb-3">
                            <label class="form-label">Tanggal Booking</label>
                            <input type="date"
                                   class="form-control @error('booking_date') is-invalid @enderror"
                                   name="booking_date"
                                   id="bookingDateInput"
                                   value="{{ old('booking_date') }}"
                                   min="{{ date('Y-m-d') }}"
                                   required>
                            <small id="shiftInfoText" class="shift-status-text"></small>
                            @error('booking_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- JAM -->
                        <div class="mb-3">
                            <label class="form-label">Jam Booking</label>
                            <small class="text-muted d-block mb-2">
                                Jam operasional: 10.00–20.00 WITA (durasi booking 1 jam).
                            </small>
                            <select class="form-select booking-time-select @error('booking_time') is-invalid @enderror" name="booking_time" id="bookingTimeSelect" required>
                                <option value="">Pilih jam</option>
                                <option value="10:00" {{ old('booking_time') == '10:00' ? 'selected' : '' }}>10:00 - 11:00</option>
                                <option value="11:00" {{ old('booking_time') == '11:00' ? 'selected' : '' }}>11:00 - 12:00</option>
                                <option value="12:00" {{ old('booking_time') == '12:00' ? 'selected' : '' }}>12:00 - 13:00</option>
                                <option value="13:00" {{ old('booking_time') == '13:00' ? 'selected' : '' }}>13:00 - 14:00</option>
                                <option value="14:00" {{ old('booking_time') == '14:00' ? 'selected' : '' }}>14:00 - 15:00</option>
                                <option value="15:00" {{ old('booking_time') == '15:00' ? 'selected' : '' }}>15:00 - 16:00</option>
                                <option value="16:00" {{ old('booking_time') == '16:00' ? 'selected' : '' }}>16:00 - 17:00</option>
                                <option value="17:00" {{ old('booking_time') == '17:00' ? 'selected' : '' }}>17:00 - 18:00</option>
                                <option value="18:00" {{ old('booking_time') == '18:00' ? 'selected' : '' }}>18:00 - 19:00</option>
                                <option value="19:00" {{ old('booking_time') == '19:00' ? 'selected' : '' }}>19:00 - 20:00</option>
                            </select>
                            @error('booking_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" id="bookingSubmitBtn" class="btn btn-dark w-100">
                            Lanjutkan Booking
                        </button>

                    </form>

                </div>

            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form         = document.getElementById('customerBookingForm');
        const barberSelect = document.getElementById('bookingBarberSelect');
        const dateInput    = document.getElementById('bookingDateInput');
        const timeSelect   = document.getElementById('bookingTimeSelect');
        const infoText     = document.getElementById('shiftInfoText');
        const submitBtn    = document.getElementById('bookingSubmitBtn');

        if (!form || !barberSelect || !dateInput || !timeSelect) return;

        const shiftMap = JSON.parse(form.dataset.shifts || '{}');

        const shiftRules = {
            pagi:  { start: '10:00', end: '18:00', label: 'Jadwal Barber: Shift Pagi (10:00 – 18:00 WITA)' },
            siang: { start: '13:00', end: '20:00', label: 'Jadwal Barber: Shift Siang (13:00 – 20:00 WITA)' },
            full:  { start: '10:00', end: '20:00', label: 'Jadwal Barber: Full Day (10:00 – 20:00 WITA)' }
        };

        function updateAvailableSlots() {
            const barberId = barberSelect.value;
            const dateVal  = dateInput.value;
            const key      = barberId + '_' + dateVal;
            const shift    = (barberId && dateVal) ? shiftMap[key] : null;

            infoText.className = 'shift-status-text';
            submitBtn.disabled = false;

            if (!barberId || !dateVal) {
                infoText.textContent = '';
                Array.from(timeSelect.options).forEach(opt => {
                    if (opt.value) opt.disabled = false;
                });
                return;
            }

            if (shift === 'off') {
                infoText.classList.add('is-off');
                infoText.textContent = 'Barber sedang libur (Off) pada tanggal ini. Silakan pilih barber atau tanggal lain.';
                timeSelect.value = '';
                Array.from(timeSelect.options).forEach(opt => {
                    if (opt.value) opt.disabled = true;
                });
                submitBtn.disabled = true;
                return;
            }

            const rule = shiftRules[shift] || { start: '10:00', end: '20:00', label: 'Jadwal Barber: Tersedia (10:00 – 20:00 WITA)' };
            infoText.classList.add('is-available');
            infoText.textContent = rule.label;

            Array.from(timeSelect.options).forEach(opt => {
                if (!opt.value) return;
                const isAllowed = opt.value >= rule.start && opt.value < rule.end;
                opt.disabled = !isAllowed;
                if (!isAllowed && timeSelect.value === opt.value) {
                    timeSelect.value = '';
                }
            });
        }

        barberSelect.addEventListener('change', updateAvailableSlots);
        dateInput.addEventListener('change', updateAvailableSlots);
        updateAvailableSlots();
    });
</script>

@endsection