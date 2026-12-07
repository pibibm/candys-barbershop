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

                <form action="{{ url('/booking') }}" method="POST">

                    @csrf

                    <!-- NAMA PELANGGAN -->
                    <div class="mb-3">
                        <label class="form-label">Nama Pelanggan</label>
                        <input type="text"
                                class="form-control"
                                name="customer_name"
                                placeholder="Masukkan nama lengkap"
                                required>
                    </div>

                    <!-- LAYANAN -->
                    <div class="mb-3">
                        <label class="form-label">Pilih Layanan</label>

                        <select class="form-select" name="service_id">
                            <option value="">Pilih layanan</option>

                            @foreach($services as $service)
                                <option value="{{ $service->id }}"
                                    {{ request('layanan') == $service->name ? 'selected' : '' }}>
                                    {{ $service->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- BARBER -->
                    <div class="mb-3">
                        <label class="form-label">Pilih Barber</label>
                        <select class="form-select" name="barber_id">
                            <option value="">Pilih barber</option>

                            @foreach($barbers as $barber)
                                <option value="{{ $barber->id }}"
                                    {{ request('barber') == $barber->name ? 'selected' : '' }}>
                                    {{ $barber->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- TANGGAL -->
                    <div class="mb-3">
                        <label class="form-label">Tanggal Booking</label>
                        <input type="date"
                                class="form-control"
                                name="booking_date"
                                min="{{ date('Y-m-d') }}"
                                required>
                    </div>

                    <!-- JAM -->
                    <div class="mb-3">
                        <label class="form-label">Jam Booking</label>
                        <small class="text-muted d-block mb-2">
                            Jam operasional: 10.00–20.00 WITA (durasi booking 1 jam).
                        </small>
                        <select class="form-select" name="booking_time" required>
                            <option value="">Pilih jam</option>
                            <option value="10:00">10:00 - 11:00</option>
                            <option value="11:00">11:00 - 12:00</option>
                            <option value="12:00">12:00 - 13:00</option>
                            <option value="13:00">13:00 - 14:00</option>
                            <option value="14:00">14:00 - 15:00</option>
                            <option value="15:00">15:00 - 16:00</option>
                            <option value="16:00">16:00 - 17:00</option>
                            <option value="17:00">17:00 - 18:00</option>
                            <option value="18:00">18:00 - 19:00</option>
                            <option value="19:00">19:00 - 20:00</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">
                        Lanjutkan Booking
                    </button>

                </form>

            </div>

        </div>
    </div>
</div>
</div>

@endsection
