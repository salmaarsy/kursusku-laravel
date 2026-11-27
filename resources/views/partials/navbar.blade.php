<nav class="navbar navbar-expand-lg navbar-dark navbar-kursusku">
    <div class="container">

        {{-- Logo Website --}}
        <a class="navbar-brand" href="{{ route('home') }}">
            KursusKu
        </a>

        {{-- Tombol Menu Mobile --}}
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        {{-- Menu Navigasi --}}
        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                {{-- Beranda --}}
                <li class="nav-item">
                    <a class="nav-link nav-button"
                       href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>

                {{-- Kursus --}}
                <li class="nav-item">
                    <a class="nav-link nav-button"
                       href="{{ route('courses.index') }}">
                        Kursus
                    </a>
                </li>

                {{-- Laporan --}}
                <li class="nav-item">
                    <a class="nav-link nav-button"
                       href="{{ route('enrollments.index') }}">
                        Laporan
                    </a>
                </li>

                {{-- Pendaftaran --}}
                <li class="nav-item">
                    <a class="nav-link nav-button"
                       href="{{ route('enrollments.create') }}">
                        Pendaftaran
                    </a>
                </li>

                {{-- Menu Ketika Belum Login --}}
                @guest

    <li class="nav-item">
        <a class="nav-link nav-button"
           href="{{ route('login') }}">
            Login
        </a>
    </li>

@endguest
                {{-- Menu Ketika Sudah Login --}}
                @auth

                    <li class="nav-item">
                        <a class="nav-link nav-button"
                           href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link nav-button"
                           href="{{ route('profile') }}">
                            Profil Saya
                        </a>
                    </li>

                    {{-- Tombol Logout --}}
                    <li class="nav-item">

                        <form method="POST"
                              action="{{ route('logout') }}">

                            @csrf

                            <button type="submit"
                                    class="nav-link nav-button">

                                Logout
                                ({{ auth()->user()->username ?? auth()->user()->name }})

                            </button>

                        </form>

                    </li>

                @endauth

            </ul>

        </div>

    </div>
</nav>
