
@extends('layouts.app')

@section('title', 'Data Pendaftaran')

@section('content')

<div class="container py-4">
    <h1 class="mb-4">Data Pendaftaran Kursus</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('enrollments.create') }}" class="btn btn-primary mb-3">
        Tambah Pendaftaran
    </a>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Participant</th>
                    <th>Email</th>
                    <th>Nama Course</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($enrollments as $enrollment)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $enrollment->participant->name ?? '-' }}</td>
                        <td>{{ $enrollment->participant->email ?? '-' }}</td>
                        <td>{{ $enrollment->course->name ?? '-' }}</td>
                        <td>{{ $enrollment->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada data pendaftaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
