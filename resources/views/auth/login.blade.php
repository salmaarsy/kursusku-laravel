
@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="login-page">

    <div class="login-wrapper">

        {{-- HEADER LOGIN --}}
        <div class="login-header">

            <span class="login-subtitle">
                ✦ KURSUSKU
            </span>

            <h1>Selamat Datang 👋</h1>

            <p>
                Masuk dengan username atau email untuk melanjutkan
                perjalanan belajar bersama KursusKu.
            </p>

        </div>


        {{-- CARD LOGIN --}}
        <div class="login-panel">

            <div class="login-panel-heading">

                <h2>Login Akun</h2>

                <p>
                    Masukkan username atau email dan password Anda.
                </p>

            </div>


            {{-- PESAN ERROR --}}
            @if ($errors->any())

                <div class="login-alert" role="alert">
                    {{ $errors->first() }}
                </div>

            @endif


            {{-- FORM LOGIN --}}
            <form action="{{ route('login.process') }}" method="POST">

                @csrf


                {{-- USERNAME / EMAIL --}}
                <div class="login-field">

                    <label for="login">
                        Username / Email
                    </label>

                    <input
                        type="text"
                        name="login"
                        id="login"
                        class="form-control"
                        placeholder="Masukkan username atau email"
                        value="{{ old('login') }}"
                        autocomplete="username"
                        required
                        autofocus
                    >

                </div>


                {{-- PASSWORD --}}
                <div class="login-field">

                    <label for="password">
                        Password
                    </label>

                    <div class="input-group">

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="btn login-toggle"
                            onclick="togglePassword()"
                            id="togglePasswordButton"
                        >
                            Lihat
                        </button>

                    </div>

                </div>


                {{-- REMEMBER ME DAN LUPA PASSWORD --}}
                <div class="login-options">

                    <div class="form-check">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            class="form-check-input"
                            id="remember"
                        >

                        <label
                            class="form-check-label"
                            for="remember"
                        >
                            Ingat saya
                        </label>

                    </div>


                    <a href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>

                </div>


                {{-- TOMBOL LOGIN --}}
                <button
                    type="submit"
                    class="login-submit"
                >
                    Masuk
                    <span>→</span>
                </button>

            </form>

        </div>


        {{-- FOOTER LOGIN --}}
        <div class="login-footer">

            Belum punya akun?

            <a href="{{ route('home') }}">
                Kembali ke Beranda
            </a>

            <p>
                © {{ date('Y') }} KursusKu.
                Belajar dan berkembang bersama.
            </p>

        </div>

    </div>

</div>


{{-- JAVASCRIPT LIHAT PASSWORD --}}
<script>

    function togglePassword() {

        const password = document.getElementById('password');

        const button = document.getElementById('togglePasswordButton');

        if (password.type === 'password') {

            password.type = 'text';

            button.textContent = 'Sembunyikan';

        } else {

            password.type = 'password';

            button.textContent = 'Lihat';

        }

    }

</script>

@endsection
