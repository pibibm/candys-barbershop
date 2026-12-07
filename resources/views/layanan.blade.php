@extends('layouts.app')

@section('title', 'Layanan - Candy\'s Barbershop')

@section('content')

@php
    $descriptions = [
        'Basic Cut' => 'Potongan rambut simpel dan rapi untuk menunjang penampilan sehari-hari.',
        'Regular Cut' => 'Potongan rambut dengan detail lebih maksimal agar penampilan terlihat segar dan stylish.',
        'Deluxe Cut' => 'Nikmati potongan rambut dengan perhatian ekstra pada detail dan hasil akhir yang lebih presisi.',
        'Signature Cut' => 'Potongan rambut eksklusif yang disesuaikan dengan gaya dan karakter pribadi Anda.',
        'Premium Cut' => 'Pengalaman potong rambut premium dengan pelayanan maksimal untuk hasil yang berkelas.',

        'Beard Trim' => 'Merapikan dan membentuk jenggot agar terlihat lebih bersih, rapi, dan terawat.',
        'Hot Towel Shaving' => 'Pengalaman mencukur yang nyaman menggunakan handuk hangat untuk membantu melembutkan rambut sebelum pencukuran.',
        'Hairwash & Styling' => 'Membersihkan rambut sekaligus menatanya agar terlihat lebih segar dan mudah diatur.',
        'Hairwash + Cut' => 'Kombinasi keramas dan potong rambut untuk memberikan tampilan yang lebih bersih dan rapi.',
        'Face Treatment' => 'Perawatan wajah untuk membantu membersihkan kulit dan memberikan sensasi wajah yang lebih segar.',

        'Hair Creambath' => 'Perawatan rambut dengan krim khusus untuk membantu menjaga kelembapan dan kelembutan rambut.',
        'Hair Spa' => 'Perawatan rambut intensif untuk membantu menutrisi rambut dan memberikan sensasi relaksasi.',
        'Basic Colouring' => 'Pilihan pewarnaan rambut sederhana untuk memberikan sentuhan warna baru pada penampilan Anda.',
        'Hair Colouring' => 'Layanan pewarnaan rambut dengan pilihan warna yang dapat disesuaikan dengan gaya Anda.',
        'Hair Perm' => 'Perawatan untuk menciptakan tekstur bergelombang atau keriting agar rambut terlihat lebih bervolume dan stylish.',

        'Cut + Beard' => 'Kombinasi potong rambut dan merapikan jenggot untuk tampilan yang lebih bersih dan maskulin.',
        'Cut + Wash + Styling' => 'Paket lengkap potong rambut, keramas, dan penataan rambut untuk hasil yang lebih maksimal.',
        'Signature Package' => 'Paket perawatan pilihan untuk memberikan pengalaman grooming yang lebih lengkap dan eksklusif.',
    ];
@endphp

<div class="services-page">
    <div class="container py-5">

        <div class="services-header">
            <h1>Our Services</h1>
            <p>Temukan layanan terbaik dari Candy's Barbershop.</p>
        </div>

        <!-- HAIRCUT -->
        <h3 class="service-category">Haircut</h3>
        <div class="row g-3 mb-5">

            @foreach($services->where('category', 'Haircut') as $service)
                <div class="col-md-4">
                    <div class="service-card">
                        <h5 class="fw-bold">{{ $service->name }}</h5>

                        <p class="service-description">
                            {{ $descriptions[$service->name] ?? 'Nikmati layanan profesional dari Candy\'s Barbershop untuk menunjang penampilan Anda.' }}
                        </p>

                        <p class="mb-0">
                            {{ $service->price !== null
                                ? 'Rp' . number_format($service->price, 0, ',', '.')
                                : 'Ask Price' }}
                        </p>

                        <a href="{{ url('/booking?layanan=' . urlencode($service->name)) }}" class="btn">
                            Pilih Layanan
                        </a>
                    </div>
                </div>
            @endforeach

        </div>

        <!-- GROOMING -->
        <h3 class="service-category">Grooming</h3>
        <div class="row g-3 mb-5">

            @foreach($services->where('category', 'Grooming') as $service)
                <div class="col-md-4">
                    <div class="service-card">
                        <h5 class="fw-bold">{{ $service->name }}</h5>

                        <p class="service-description">
                            {{ $descriptions[$service->name] ?? 'Nikmati layanan profesional dari Candy\'s Barbershop untuk menunjang penampilan Anda.' }}
                        </p>

                        <p class="mb-0">
                            {{ $service->price !== null
                                ? 'Rp' . number_format($service->price, 0, ',', '.')
                                : 'Ask Price' }}
                        </p>

                        <a href="{{ url('/booking?layanan=' . urlencode($service->name)) }}" class="btn">
                            Pilih Layanan
                        </a>
                    </div>
                </div>
            @endforeach

        </div>

        <!-- TREATMENT -->
        <h3 class="service-category">Treatment</h3>
        <div class="row g-3 mb-5">

            @foreach($services->where('category', 'Treatment') as $service)
                <div class="col-md-4">
                    <div class="service-card">
                        <h5 class="fw-bold">{{ $service->name }}</h5>

                        <p class="service-description">
                            {{ $descriptions[$service->name] ?? 'Nikmati layanan profesional dari Candy\'s Barbershop untuk menunjang penampilan Anda.' }}
                        </p>

                        <p class="mb-0">
                            {{ $service->price !== null
                                ? 'Rp' . number_format($service->price, 0, ',', '.')
                                : 'Ask Price' }}
                        </p>

                        <a href="{{ url('/booking?layanan=' . urlencode($service->name)) }}" class="btn">
                            Pilih Layanan
                        </a>
                    </div>
                </div>
            @endforeach

        </div>

        <!-- PACKAGE -->
        <h3 class="service-category">Package</h3>
        <div class="row g-3 mb-5">

            @foreach($services->where('category', 'Package') as $service)
                <div class="col-md-4">
                    <div class="service-card">
                        <h5 class="fw-bold">{{ $service->name }}</h5>

                        <p class="service-description">
                            {{ $descriptions[$service->name] ?? 'Nikmati layanan profesional dari Candy\'s Barbershop untuk menunjang penampilan Anda.' }}
                        </p>

                        <p class="mb-0">
                            {{ $service->price !== null
                                ? 'Rp' . number_format($service->price, 0, ',', '.')
                                : 'Ask Price' }}
                        </p>

                        <a href="{{ url('/booking?layanan=' . urlencode($service->name)) }}" class="btn">
                            Pilih Layanan
                        </a>
                    </div>
                </div>
            @endforeach

        </div>

    </div>
</div>

@endsection
