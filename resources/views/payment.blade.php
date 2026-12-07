@extends('layouts.app')

@section('title', 'Payment - Candy\'s Barbershop')

@section('content')

<div class="payment-page">
    <div class="container py-5">

        <div class="payment-header text-center mb-4">
            <h1>Payment</h1>
            <p>Lakukan pembayaran untuk booking layananmu.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-7">

                <div class="payment-card">

                    <h5>Ringkasan Pesanan</h5>

                    @if(session('error'))
                        <div class="alert alert-danger mt-3">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger mt-3">
                            @foreach($errors->all() as $error)
                                <p class="mb-0">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <div class="payment-detail">
                        <span>Layanan</span>
                        <strong>{{ $booking->service->name }}</strong>
                    </div>

                    <div class="payment-detail">
                        <span>Barber</span>
                        <strong>{{ $booking->barber->name }}</strong>
                    </div>

                    <div class="payment-detail">
                        <span>Tanggal</span>
                        <strong>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }}</strong>
                    </div>

                    <div class="payment-detail">
                        <span>Jam</span>
                        <strong>{{ substr($booking->booking_time, 0, 5) }}</strong>
                    </div>

                    <div class="payment-total">
                        <span>Total Pembayaran</span>
                        <strong>
                            {{ $booking->service->price !== null
                                ? 'Rp' . number_format($booking->service->price, 0, ',', '.')
                                : 'Hubungi kami untuk harga' }}
                        </strong>
                    </div>

                    @if($booking->service->price !== null)

                        <button type="button" id="pay-button" class="btn w-100 mt-4">
                            Bayar Sekarang
                        </button>

                        <div id="payment-error" class="alert alert-danger mt-3 d-none"></div>

                        <script
                            src="https://app.sandbox.midtrans.com/snap/snap.js"
                            data-client-key="{{ config('midtrans.client_key') }}">
                        </script>

                        <script>
                            const payButton = document.getElementById('pay-button');
                            const paymentError = document.getElementById('payment-error');

                            payButton.addEventListener('click', function () {
                                payButton.disabled = true;
                                payButton.textContent = 'Memproses...';
                                paymentError.classList.add('d-none');

                                fetch("{{ url('/payment/' . $booking->id . '/snap-token') }}", {
                                    method: 'POST',
                                    headers: {
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    }
                                })
                                .then(async response => {
                                    const data = await response.json();

                                    if (!response.ok) {
                                        throw new Error(data.message || 'Gagal membuat transaksi pembayaran.');
                                    }

                                    return data;
                                })
                                .then(data => {
                                    if (!data.snap_token) {
                                        throw new Error('Token pembayaran tidak ditemukan.');
                                    }

                                    window.snap.pay(data.snap_token, {
                                        onSuccess: function () {
                                            alert('Pembayaran berhasil. Status akan diperbarui setelah verifikasi Midtrans.');
                                            window.location.href = "{{ url('/my-booking') }}";
                                        },

                                        onPending: function () {
                                            alert('Pembayaran sedang menunggu penyelesaian.');
                                            window.location.href = "{{ url('/my-booking') }}";
                                        },

                                        onError: function () {
                                            alert('Pembayaran gagal. Silakan coba kembali.');
                                            payButton.disabled = false;
                                            payButton.textContent = 'Bayar Sekarang';
                                        },

                                        onClose: function () {
                                            payButton.disabled = false;
                                            payButton.textContent = 'Bayar Sekarang';
                                        }
                                    });
                                })
                                .catch(error => {
                                    paymentError.textContent = error.message;
                                    paymentError.classList.remove('d-none');

                                    payButton.disabled = false;
                                    payButton.textContent = 'Bayar Sekarang';
                                });
                            });
                        </script>

                    @else
                        <div class="alert alert-warning mt-4">
                            Silakan hubungi admin untuk mengetahui harga layanan sebelum melakukan pembayaran.
                        </div>
                    @endif

                </div>

            </div>
        </div>

    </div>
</div>

@endsection
