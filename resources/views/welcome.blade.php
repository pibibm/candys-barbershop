<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candy's Barbershop</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <a class="navbar-brand" href="#">
                ✂ Candy's Barbershop
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#layanan">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#barber">Barber</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">My Booking</a>
                    </li>
                </ul>

                <a href="#" class="nav-link me-3">Login / Register</a>
                <a href="#" class="btn btn-main">Booking Sekarang</a>
            </div>

        </div>
    </nav>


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

                <div class="col-md-5">
                    <h5 class="fw-bold">✂ Candy's Barbershop</h5>

                    <p class="text-secondary small">
                        Memberikan pengalaman potong rambut terbaik
                        dengan layanan profesional dan booking online.
                    </p>
                </div>

                <div class="col-md-4">
                    <h6 class="fw-bold">Informasi</h6>
                    <p class="text-secondary small">
                        Jam Operasional: 10.00 - 20.00 WITA
                    </p>
                    <p class="text-secondary small">
                        Layanan dan Booking Online
                    </p>
                </div>

                <div class="col-md-3">
                    <h6 class="fw-bold">Tautan</h6>
                    <p class="small"><a href="#" class="text-secondary">Home</a></p>
                    <p class="small"><a href="#layanan" class="text-secondary">Layanan</a></p>
                    <p class="small"><a href="#barber" class="text-secondary">Barber</a></p>
                </div>

            </div>

            <hr>

            <p class="text-center text-secondary small mb-0">
                © 2026 Candy's Barbershop. All Rights Reserved.
            </p>

        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
