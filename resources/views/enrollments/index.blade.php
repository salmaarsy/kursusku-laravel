
@extends('layouts.app')

@section('title', 'Data Pendaftaran')

@section('content')

<div class="container-fluid py-4 enrollment-page">

    <section class="enrollment-section">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <span class="section-label">
                    <i class="fas fa-graduation-cap me-2"></i>
                    DATA PEMBELAJARAN
                </span>

                <h1 class="courses-title mt-3 mb-2">
                    <i class="fas fa-users me-2"></i>
                    Data Pendaftaran Kursus
                </h1>

                <p class="courses-subtitle mb-0">
                    Lihat dan pantau peserta yang mendaftar kursus.
                </p>
            </div>

            <a href="{{ route('enrollments.create') }}"
               class="btn btn-purple">
                <i class="fas fa-plus me-2"></i>
                Tambah Pendaftaran
            </a>

        </div>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="kursusku-alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- CARD TABEL --}}
        <div class="card enrollment-card">

            <div class="card-body">

                {{-- JUDUL TABEL --}}
                <div class="report-heading mb-4">
                    <h3>
                        <i class="fas fa-clipboard-list me-2"></i>
                        Daftar Peserta
                    </h3>

                    <p>
                        Informasi peserta dan kursus yang diikuti.
                    </p>
                </div>

                {{-- TABEL --}}
                <div class="table-responsive">

                    <table class="table enrollment-table align-middle mb-0">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Foto</th>
                                <th>Nama Peserta</th>
                                <th>Email</th>
                                <th>Nama Kursus</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($enrollments as $enrollment)

                                <tr>

                                    {{-- NOMOR --}}
                                    <td>
                                        <span class="number-badge">
                                            {{ $loop->iteration }}
                                        </span>
                                    </td>

                                    {{-- FOTO PESERTA --}}
                                    <td>
                                        @if($enrollment->participant?->photo)
                                            <img src="{{ asset('storage/' . $enrollment->participant->photo) }}" alt="Foto {{ $enrollment->participant->name }}" width="44" height="44" class="rounded-circle" style="object-fit:cover">
                                        @else
                                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-secondary" style="width:44px;height:44px"><i class="fas fa-user"></i></span>
                                        @endif
                                    </td>

                                    {{-- NAMA PESERTA --}}
                                    <td class="participant-name">{{ $enrollment->participant->name ?? '-' }}</td>

                                    {{-- EMAIL --}}
                                    <td>
                                        <i class="fas fa-envelope me-2 email-icon"></i>
                                        {{ $enrollment->participant->email ?? '-' }}
                                    </td>

                                    {{-- NAMA KURSUS --}}
                                    <td class="course-name">
                                        <i class="fas fa-book-open me-2"></i>
                                        {{ $enrollment->course->name ?? '-' }}
                                    </td>

                                    {{-- STATUS --}}
                                    <td>
                                        <span class="enrollment-status status-{{ strtolower($enrollment->status ?? '') }}">
                                            {{ ucfirst($enrollment->status ?? '-') }}
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center empty-data">

                                        <i class="fas fa-folder-open fa-3x mb-3"></i>

                                        <p class="mb-0">
                                            Belum ada data pendaftaran.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- INFORMASI DATA --}}
                <div class="enrollment-footer mt-4">

                    <div class="data-information">
                        <i class="fas fa-info-circle me-2"></i>

                        Menampilkan
                        {{ $enrollments->count() }}
                        data pendaftaran
                    </div>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection
