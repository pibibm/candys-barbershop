@extends('layouts.app')

@section('title', 'Login - Candy\'s Barbershop')

@section('content')

<div class="login-page">
    <div class="container py-5">

        <div class="login-header text-center mb-4">
            <h1>Welcome Back!</h1>
            <p>Masuk ke akun Candy's Barbershop.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-5">

                <div class="login-card">
                    <form action="{{ url('/login') }}" method="POST">
                        @csrf
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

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
                                    placeholder="Masukkan password"
                                    required>
                        </div>

                        <button type="submit" class="btn w-100">
                            Login
                        </button>

                        <p class="text-center mt-4 mb-0">
                            Belum punya akun?
                            <a href="{{ url('/register') }}">Register</a>
                        </p>

                    </form>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
