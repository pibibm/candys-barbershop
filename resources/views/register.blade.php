@extends('layouts.app')

@section('title', 'Register - Candy\'s Barbershop')

@section('content')

<div class="register-page">
    <div class="container py-5">

        <div class="register-header text-center mb-4">
            <h1>Create Account</h1>
            <p>Daftar akun baru Candy's Barbershop.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-5">

                <div class="register-card">
                    <form action="{{ url('/register') }}" method="POST">
                        @csrf
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text"
                                    class="form-control"
                                    name="name"
                                    placeholder="Masukkan nama lengkap"
                                    value="{{ old('name') }}"
                                    required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                    class="form-control"
                                    name="email"
                                    placeholder="Masukkan email"
                                    value="{{ old('email') }}"
                                    required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password"
                                    class="form-control"
                                    name="password"
                                    placeholder="Buat password"
                                    minlength="8"
                                    required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password"
                                    class="form-control"
                                    name="password_confirmation"
                                    placeholder="Ulangi password"
                                    required>
                        </div>

                        <button type="submit" class="btn w-100">
                            Register
                        </button>

                        <p class="text-center mt-4 mb-0">
                            Sudah punya akun?
                            <a href="{{ url('/login') }}">Login</a>
                        </p>

                    </form>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
