@extends('layouts.app')

@section('title', 'Barber - Candy\'s Barbershop')

@section('content')

<div class="barber-page">
    <div class="container py-5">

        <div class="barber-header">
            <h1>Our Barbers</h1>
            <p>Kenali barber profesional Candy's Barbershop.</p>
        </div>

        <div class="row justify-content-center g-4">

            @foreach($barbers as $barber)
                <div class="col-md-4">
                    <div class="barber-card text-center">
                        <h4 class="fw-bold">{{ $barber->name }}</h4>
                        <p>Barber</p>

                        <a href="{{ url('/booking?barber=' . urlencode($barber->name)) }}"
                           class="btn">
                            Pilih Barber
                        </a>
                    </div>
                </div>
            @endforeach

        </div>

    </div>
</div>

@endsection
