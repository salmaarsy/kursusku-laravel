@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')

<div class="container-fluid py-4 courses-page">

    <section class="courses-section">

        {{-- HEADER HALAMAN --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <span class="section-label">
                    <i class="fas fa-book-open me-2"></i>
                    DATA PEMBELAJARAN
                </span>

                <h1 class="courses-title mt-3 mb-2">
                    <i class="fas fa-book-open me-2"></i>
                    Daftar Kursus
                </h1>

                <p class="courses-subtitle mb-0">
                    Kelola dan lihat semua kursus yang tersedia di KursusKu.
                </p>
            </div>

            <a href="{{ route('courses.create') }}" class="btn btn-purple">
                <i class="fas fa-plus me-2"></i>
                Tambah Kursus
            </a>

        </div>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="kursusku-alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- PENCARIAN DAN FILTER --}}
        <form method="GET"
              action="{{ route('courses.index') }}"
              class="row g-2 mb-4 course-filter">

            <div class="col-lg-6 col-md-12">
                <input
                    type="search"
                    name="q"
                    value="{{ $search ?? request('q') }}"
                    class="form-control"
                    placeholder="Cari kode atau nama kursus..."
                >
            </div>

            <div class="col-lg-3 col-md-6">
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

            <div class="col-lg-3 col-md-6 d-flex gap-2">

                <button type="submit" class="btn btn-purple btn-search">
                    <i class="fas fa-search me-1"></i>
                    Cari
                </button>

                <a href="{{ route('courses.index') }}"
                   class="btn btn-reset">
                    <i class="fas fa-sync-alt me-1"></i>
                    Reset
                </a>

            </div>

        </form>

        {{-- TABEL KURSUS --}}
        <div class="card table-card">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table course-table align-middle mb-0">

                        <thead>
                            <tr>
                                <th>No.</th>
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

                                    {{-- NOMOR --}}
                                    <td>
                                        {{ $courses->firstItem() + $loop->index }}
                                    </td>

                                    {{-- KODE KURSUS --}}
                                    <td>
                                        <span class="course-code">
                                            {{ $course->code }}
                                        </span>
                                    </td>

                                    {{-- NAMA KURSUS --}}
                                    <td class="course-name">
                                        {{ $course->name }}
                                    </td>

                                    {{-- BIAYA --}}
                                    <td>
                                        Rp{{ number_format($course->fee, 0, ',', '.') }}
                                    </td>

                                    {{-- KUOTA --}}
                                    <td>
                                        {{ $course->quota }}
                                    </td>

                                    {{-- TANGGAL MULAI --}}
                                    <td>
                                        {{ $course->start_date
                                            ? \Carbon\Carbon::parse($course->start_date)->format('d-m-Y')
                                            : '-' }}
                                    </td>

                                    {{-- STATUS --}}
                                    <td>

                                        <span class="status-badge status-{{ strtolower($course->status) }}">
                                            {{ ucfirst($course->status) }}
                                        </span>

                                    </td>

                                    {{-- AKSI --}}
                                    <td>

                                        <div class="course-actions">

                                            {{-- DETAIL --}}
                                            <a href="{{ route('courses.show', $course) }}"
                                               class="btn btn-detail">
                                                Detail
                                            </a>

                                            {{-- EDIT --}}
                                            <a href="{{ route('courses.edit', $course) }}"
                                               class="btn btn-edit">
                                                Edit
                                            </a>

                                            {{-- HAPUS --}}
                                            <form
                                                action="{{ route('courses.destroy', $course) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus kursus ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-delete">
                                                    <i class="fas fa-trash-alt me-1"></i>
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="text-center empty-data">
                                        <i class="fas fa-folder-open fa-2x mb-2"></i>
                                        <p class="mb-0">Belum ada data kursus.</p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- INFORMASI DATA DAN PAGINATION --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

                    <div class="data-information">
                        <i class="fas fa-info-circle me-1"></i>

                        Menampilkan
                        {{ $courses->firstItem() ?? 0 }}
                        -
                        {{ $courses->lastItem() ?? 0 }}
                        dari
                        {{ $courses->total() }}
                        data
                    </div>

                    <div class="course-pagination">
                        {{ $courses->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection
