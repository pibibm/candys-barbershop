@extends('layouts.app')

@section('title', "Home - Candy's Barbershop")

@section('content')
@if (session('success'))
    <div class="container mt-3">
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    </div>
@endif

    


    <!-- HERO SECTION -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-md-6">
                    <p class="text-uppercase small fw-bold">
                        ✦ Welcome to Candy's Barbershop
                    </p>

                    <h1>
                        Gaya Rambut Terbaik,
                        Booking Barbershop
                        <span class="highlight">Tanpa Antri</span>
                    </h1>

                    <p class="text-secondary mt-3">
                        Dapatkan pengalaman potong rambut terbaik
                        dengan barberman profesional. Pilih layanan,
                        tentukan jadwal, dan lakukan booking secara online.
                    </p>

                    <a href="#" class="btn btn-main mt-3">
                        Booking Sekarang →
                    </a>

                    <a href="#layanan" class="btn btn-outline-dark mt-3 ms-2">
                        Lihat Layanan
                    </a>
                </div>

                <div class="col-md-6">
                    <img
                        src="https://images.unsplash.com/photo-1503951914875-452162b0f3f1?w=900"
                        class="hero-image"
                        alt="Interior barbershop">
                </div>

            </div>
        </div>
    </section>


    <!-- KEUNGGULAN -->
    <section class="feature-section section-padding">
        <div class="container">

            <h3 class="section-title">
                Mengapa Candy's Barbershop?
            </h3>

            <p class="small mb-4">
                Nikmati pengalaman potong rambut yang nyaman dan praktis.
            </p>

            <div class="row g-3">

                <div class="col-md-3">
                    <div class="feature-card">
                        <h5>✂</h5>
                        <h6>Barberman Profesional</h6>
                        <p class="small">
                            Ditangani oleh barberman yang berpengalaman.
                        </p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="feature-card">
                        <h5>◷</h5>
                        <h6>Booking Online</h6>
                        <p class="small">
                            Tentukan jadwal potong rambut dengan mudah.
                        </p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="feature-card">
                        <h5>★</h5>
                        <h6>Free Welcome Drink</h6>
                        <p class="small">
                            Nikmati kenyamanan selama menunggu layanan.
                        </p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="feature-card">
                        <h5>▣</h5>
                        <h6>All Slots Real-Time</h6>
                        <p class="small">
                            Lihat ketersediaan jadwal booking.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- LAYANAN -->
    <section class="section-padding" id="layanan">
        <div class="container">

            <p class="small text-uppercase fw-bold">
                ✦ Our Services
            </p>

            <h3 class="section-title">Layanan Pilihan Kami</h3>

            <p class="text-secondary mb-4">
                Pilih layanan sesuai kebutuhan dan gaya rambut Anda.
            </p>

            <div class="row g-3">

                <div class="col-md-3">
                    <div class="service-card">
                        <h5>Classic Haircut</h5>
                        <p class="text-secondary small">
                            Potongan rambut klasik dan rapi.
                        </p>
                        <p class="service-price">Rp 50.000</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            Pilih Layanan
                        </a>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="service-card">
                        <h5>Grooming & Shaving</h5>
                        <p class="text-secondary small">
                            Perawatan dan pencukuran rambut wajah.
                        </p>
                        <p class="service-price">Rp 35.000</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            Pilih Layanan
                        </a>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="service-card">
                        <h5>Haircut & Treatment</h5>
                        <p class="text-secondary small">
                            Potong rambut dengan perawatan tambahan.
                        </p>
                        <p class="service-price">Rp 70.000</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            Pilih Layanan
                        </a>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="service-card">
                        <h5>Gentleman's Full Package</h5>
                        <p class="text-secondary small">
                            Paket perawatan lengkap untuk pria.
                        </p>
                        <p class="service-price">Rp 110.000</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            Pilih Layanan
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- BARBERMAN -->
    <section class="section-padding bg-light" id="barber">
        <div class="container">

            <p class="small text-uppercase fw-bold">
                ✦ Meet Our Barbers
            </p>

            <h3 class="section-title">Temui Master Barber Kami</h3>

            <p class="text-secondary mb-4">
                Tiga profesional terbaik yang siap memberikan hasil
                potongan rambut terbaik.
            </p>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="barber-card">
                        <img
                            src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=600"
                            class="barber-image"
                            alt="Barber Ryan">

                        <h5 class="mt-3">Ryan Pratama</h5>
                        <p class="text-secondary small">
                            Master Barber
                        </p>

                        <a href="#" class="btn btn-main w-100">
                            Pilih Barber
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="barber-card">
                        <img
                            src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=600"
                            class="barber-image"
                            alt="Barber Eka">

                        <h5 class="mt-3">Eka Wijaya</h5>
                        <p class="text-secondary small">
                            Senior Barber
                        </p>

                        <a href="#" class="btn btn-main w-100">
                            Pilih Barber
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="barber-card">
                        <img
                            src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600"
                            class="barber-image"
                            alt="Barber Dinar">

                        <h5 class="mt-3">Dinar</h5>
                        <p class="text-secondary small">
                            Creative Stylist
                        </p>

                        <a href="#" class="btn btn-main w-100">
                            Pilih Barber
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- BOOKING BANNER -->
    <section class="section-padding">
        <div class="container">

            <div class="booking-banner">
                <div class="row align-items-center">

                    <div class="col-md-8">
                        <h4 class="fw-bold">
                            Jadwalkan Potongan Anda Dalam 2 Menit!
                        </h4>

                        <p class="text-secondary mb-0">
                            Pilih barberman, layanan, dan jadwal
                            yang sesuai dengan waktu Anda.
                        </p>
                    </div>

                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <a href="#" class="btn btn-main">
                            Reservasi Sekarang
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </section>


    <!-- FOOTER -->
    <footer>
        <div class="container">

            <div class="row">

                <div class="col-md-6">
                    <h5 class="fw-bold">✂ Candy's Barbershop</h5>

                    <p class="text-secondary small">
                        Memberikan pengalaman potong rambut terbaik
                        dengan layanan profesional dan booking online.
                    </p>
                </div>

                <div class="col-md-6">
                    <h6 class="fw-bold">Informasi</h6>
                    <p class="text-secondary small">
                        Jam Operasional: 10.00 - 20.00 WITA
                    </p>
                    <p class="text-secondary small">
                        Layanan dan Booking Online
                    </p>
                </div>

            </div>

            <hr>

            <p class="text-center text-secondary small mb-0">
                © 2026 Candy's Barbershop. All Rights Reserved.
            </p>

        </div>
    </footer>

@endsection