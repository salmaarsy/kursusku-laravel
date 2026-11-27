
@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

<div class="profile-page">
    <div class="profile-wrapper">

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data Anda!</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- KARTU PROFIL --}}
        <div class="profile-card">

            {{-- BANNER --}}
            <div class="profile-banner"></div>

            {{-- IDENTITAS --}}
            <div class="profile-identity">

                <div class="profile-avatar">
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                </div>

                <h2>{{ $user->name }}</h2>

                <p>{{ $user->email }}</p>

                <span class="profile-status">
                    ● Akun Aktif
                </span>

            </div>

            <div class="profile-divider"></div>

            {{-- INFORMASI PROFIL --}}
            <div class="profile-information">

                <div class="profile-heading">
                    <h3>Informasi Akun</h3>
                    <p>Kelola informasi profil akun KursusKu Anda.</p>
                </div>

                <form action="{{ route('profile.update') }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="profile-form-grid">

                        {{-- NAMA --}}
                        <div class="profile-field">
                            <label for="name">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}"
                                placeholder="Masukkan nama lengkap"
                                required
                            >

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- EMAIL --}}
                        <div class="profile-field">
                            <label for="email">
                                Alamat Email
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}"
                                placeholder="Masukkan email"
                                required
                            >

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- ID AKUN --}}
                        <div class="profile-field">
                            <label>ID Pengguna</label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $user->id }}"
                                readonly
                            >
                        </div>

                        {{-- STATUS --}}
                        <div class="profile-field">
                            <label>Status Akun</label>

                            <input
                                type="text"
                                class="form-control"
                                value="Aktif"
                                readonly
                            >
                        </div>

                    </div>

                    {{-- TOMBOL --}}
                    <div class="profile-actions">

                        <a href="{{ route('home') }}"
                           class="profile-back">
                            ← Kembali
                        </a>

                        <button type="submit"
                                class="profile-save">
                            Simpan Perubahan →
                        </button>

                    </div>

                </form>

            </div>

        </div>

        {{-- FOOTER --}}
        <div class="profile-footer">
            © {{ date('Y') }} KursusKu.
            Belajar dan berkembang bersama.
        </div>

    </div>
</div>

@endsection
