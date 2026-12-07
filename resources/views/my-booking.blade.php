@extends('layouts.app')

@section('title', 'My Booking - Candy\'s Barbershop')

@section('content')

<div class="my-booking-page">
    <div class="container py-5">

        <div class="my-booking-header mb-4">
            <h1>My Booking</h1>
            <p>Lihat riwayat pemesanan layanan Candy's Barbershop.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($bookings->isNotEmpty())

            @foreach($bookings as $booking)

                <div class="booking-history-card mb-4">

                    <div class="booking-history-header">
                        <h5>Riwayat Pemesanan</h5>
                        <span>
                            Booking #{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    <div class="booking-history-detail">

                        <div>
                            <small>Nama Pelanggan</small>
                            <p>{{ $booking->customer_name }}</p>
                        </div>

                        <div>
                            <small>Layanan</small>
                            <p>{{ $booking->service->name }}</p>
                        </div>

                        <div>
                            <small>Barber</small>
                            <p>{{ $booking->barber->name }}</p>
                        </div>

                        <div>
                            <small>Tanggal</small>
                            <p>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }}</p>
                        </div>

                        <div>
                            <small>Jam</small>
                            <p>{{ substr($booking->booking_time, 0, 5) }}</p>
                        </div>

                        <div>
                            <small>Total Harga</small>
                            <p>
                                {{ $booking->service->price !== null
                                    ? 'Rp' . number_format($booking->service->price, 0, ',', '.')
                                    : 'Ask Price' }}
                            </p>
                        </div>

                    </div>

                    <div class="booking-history-footer">
                        <span class="booking-status">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>

                    @if($booking->status == 'pending')
                        <div class="mt-4">
                            <a href="{{ url('/payment/' . $booking->id) }}" class="btn btn-dark w-100 mb-2">
                                Lanjutkan Pembayaran
                            </a>

                            <a href="{{ url('/payment/' . $booking->id . '/check') }}" class="btn btn-outline-primary w-100">
                                Periksa Status Pembayaran
                            </a>
                        </div>
                    @endif
                </div>

            @endforeach

        @else

            <div class="alert alert-info">
                Belum ada booking yang dapat ditampilkan.
            </div>

        @endif

    </div>
</div>

@endsection
