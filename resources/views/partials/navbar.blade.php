<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #080B6B;">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            Candy's Barbershop
        </a>

        <!-- Tombol Menu Mobile -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu Navigasi -->
        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/layanan') }}">Layanan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/barber') }}">Barber</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/booking') }}">Booking</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/my-booking') }}">My Booking</a>
                </li>

                <!-- Jika belum Login -->
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/login') }}">Login</a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <a class="btn"
                           style="background-color: #EAB308; color: #080B6B; font-weight: 600;"
                           href="{{ url('/register') }}">
                            Register
                        </a>
                    </li>
                @endguest

                <!-- Jika sudah Login -->
                @auth
                    <li class="nav-item">
                        <span class="nav-link">
                            Halo, {{ Auth::user()->name }}
                        </span>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <form action="{{ url('/logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn"
                                style="background-color: #EAB308; color: #080B6B; font-weight: 600;">
                                Logout
                            </button>
                        </form>
                    </li>
                @endauth

            </ul>

        </div>
    </div>
</nav>
