@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="dashboard-page">

    <div class="dashboard-wrapper">

        {{-- HEADER --}}
        <div class="dashboard-header">

            <span class="dashboard-subtitle">
                ✦ KURSUSKU
            </span>

            <h1>Dashboard</h1>

            <p>
                Selamat datang di platform pembelajaran KursusKu.
                Mari lanjutkan perjalanan belajar Anda.
            </p>

        </div>

        {{-- CARD DASHBOARD --}}
        <div class="dashboard-card">

            <div class="dashboard-card-content">

                <span class="dashboard-icon">👋</span>

                <h2>
                    Selamat datang, {{ $user->name }}!
                </h2>

                <p>
                    Terima kasih telah menggunakan KursusKu.
                    Mari lanjutkan perjalanan belajar dan
                    kembangkan kemampuan Anda.
                </p>

            </div>

            <div class="dashboard-divider"></div>

            {{-- INFORMASI AKUN --}}
            <div class="dashboard-section-title">
                <h3>Informasi Akun</h3>
                <p>Informasi pengguna yang sedang login.</p>
            </div>

            <div class="dashboard-info">

                <div class="dashboard-info-item">
                    <span>Nama Lengkap</span>
                    <strong>{{ $user->name }}</strong>
                </div>

                <div class="dashboard-info-item">
                    <span>Username</span>
                    <strong>{{ $user->username ?? '-' }}</strong>
                </div>

                <div class="dashboard-info-item">
                    <span>Email</span>
                    <strong>{{ $user->email }}</strong>
                </div>

            </div>

            {{-- TOMBOL --}}
            <div class="dashboard-actions">

                <a href="{{ route('profile') }}"
                   class="dashboard-button">
                    Lihat Profil Saya →
                </a>

                <a href="{{ route('courses.index') }}"
                   class="dashboard-back">
                    Jelajahi Kursus
                </a>

            </div>

        </div>

        {{-- FOOTER --}}
        <div class="dashboard-footer">
            © {{ date('Y') }} KursusKu.
            Belajar dan berkembang bersama.
        </div>

    </div>

</div>

@endsection
