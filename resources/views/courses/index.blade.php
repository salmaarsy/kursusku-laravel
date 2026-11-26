@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')

<div class="container py-5">
    <section class="courses-section">

        {{-- Header Halaman --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <span class="section-label">DATA PEMBELAJARAN</span>

                <h1 class="courses-title mt-3">
                    Daftar Kursus
                </h1>

                <p class="courses-subtitle">
                    Kelola dan lihat semua kursus yang tersedia di KursusKu.
                </p>
            </div>

            <a href="{{ route('courses.create') }}" class="btn btn-purple">
                + Tambah Kursus
            </a>
        </div>

        {{-- Notifikasi Berhasil --}}
        @if(session('success'))
            <div class="alert alert-success rounded-3">
                {{ session('success') }}
            </div>
        @endif

        {{-- Form Pencarian dan Filter --}}
        <form method="GET"
              action="{{ route('courses.index') }}"
              class="row g-2 mb-4">

            {{-- Pencarian --}}
            <div class="col-md-6">
                <input
                    type="search"
                    name="q"
                    value="{{ $search ?? request('q') }}"
                    class="form-control"
                    placeholder="Cari kode atau nama kursus">
            </div>

            {{-- Filter Status --}}
            <div class="col-md-3">
                <select name="status" class="form-select">

                    <option value="">Semua Status</option>

                    <option value="open"
                        @selected(($status ?? request('status')) === 'open')>
                        Open
                    </option>

                    <option value="closed"
                        @selected(($status ?? request('status')) === 'closed')>
                        Closed
                    </option>

                    <option value="draft"
                        @selected(($status ?? request('status')) === 'draft')>
                        Draft
                    </option>

                </select>
            </div>

            {{-- Tombol Pencarian --}}
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-purple">
                    Cari
                </button>

                <a href="{{ route('courses.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>

        </form>

        {{-- Tabel Daftar Kursus --}}
        <div class="card table-card">
            <div class="card-body p-4">

                <div class="table-responsive">
                    <table class="table table-hover align-middle course-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Kursus</th>
                                <th>Nama Kursus</th>
                                <th>Biaya</th>
                                <th>Kuota</th>
                                <th>Tanggal Mulai</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($courses as $course)

                                <tr>
                                    {{-- Nomor --}}
                                    <td>
                                        {{ $courses->firstItem() + $loop->index }}
                                    </td>

                                    {{-- Kode Kursus --}}
                                    <td>
                                        {{ $course->code }}
                                    </td>

                                    {{-- Nama Kursus --}}
                                    <td class="fw-semibold">
                                        {{ $course->name }}
                                    </td>

                                    {{-- Biaya --}}
                                    <td>
                                        Rp{{ number_format($course->fee, 0, ',', '.') }}
                                    </td>

                                    {{-- Kuota --}}
                                    <td>
                                        {{ $course->quota }}
                                    </td>

                                    {{-- Tanggal Mulai --}}
                                    <td>
                                        {{ $course->start_date
                                            ? \Carbon\Carbon::parse($course->start_date)->format('d-m-Y')
                                            : '-' }}
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        <span class="status-badge">
                                            {{ ucfirst($course->status) }}
                                        </span>
                                    </td>

                                    {{-- Tombol Aksi --}}
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center align-items-center gap-2 flex-nowrap">

                                            {{-- Detail --}}
                                            <a href="{{ route('courses.show', $course) }}"
                                               class="btn btn-detail">
                                                Detail
                                            </a>

                                            {{-- Edit --}}
                                            <a href="{{ route('courses.edit', $course) }}"
                                               class="btn btn-edit">
                                                Edit
                                            </a>

                                            {{-- Hapus --}}
                                            <form
                                                action="{{ route('courses.destroy', $course) }}"
                                                method="POST"
                                                class="m-0"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus kursus ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-delete">
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        Belum ada data kursus.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                    <div class="mt-3">
    {{ $courses->links() }}
</div>
                </div>

                {{-- Pagination --}}
                @if(method_exists($courses, 'links'))
                    <div class="mt-4">
                       {{ $courses->links('pagination::bootstrap-5') }}
                    </div>
                @endif

            </div>
        </div>

    </section>
</div>

@endsection
