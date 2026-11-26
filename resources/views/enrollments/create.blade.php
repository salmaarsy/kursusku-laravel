@extends('layouts.app')

@section('title', 'Pendaftaran Kursus')

@section('content')

<div class="enrollment-page">
    <div class="enrollment-wrapper">

        {{-- Header --}}
        <div class="enrollment-header">
            <span class="enrollment-subtitle">✦ KURSUSKU</span>

            <h1>Pendaftaran Kursus</h1>

            <p>
                Mulai perjalanan belajar Anda bersama KursusKu.
                Pilih peserta dan kursus yang ingin didaftarkan.
            </p>
        </div>

        {{-- Formulir --}}
        <div class="enrollment-panel">

            <div class="enrollment-panel-heading">
                <h2>Formulir Pendaftaran</h2>
                <p>Lengkapi informasi berikut dengan benar.</p>
            </div>

            <form method="POST" action="{{ route('enrollments.store') }}">
                @csrf

                {{-- Participant --}}
                <div class="enrollment-field">
                    <label for="participant_id">Pilih Participant</label>

                    <select
                        name="participant_id"
                        id="participant_id"
                        class="form-select @error('participant_id') is-invalid @enderror"
                        required
                    >
                        <option value="">-- Pilih Participant --</option>

                        @foreach ($participants as $participant)
                            <option
                                value="{{ $participant->id }}"
                                @selected(old('participant_id') == $participant->id)
                            >
                                {{ $participant->name }} - {{ $participant->email }}
                            </option>
                        @endforeach
                    </select>

                    @error('participant_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Course --}}
                <div class="enrollment-field">
                    <label for="course_id">Pilih Course</label>

                    <select
                        name="course_id"
                        id="course_id"
                        class="form-select @error('course_id') is-invalid @enderror"
                        required
                    >
                        <option value="">-- Pilih Course --</option>

                        @foreach ($courses as $course)
                            <option
                                value="{{ $course->id }}"
                                @selected(old('course_id') == $course->id)
                            >
                                {{ $course->code }} - {{ $course->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('course_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Informasi --}}
                <div class="enrollment-availability" role="status">
                    <span>✦</span>
                    Pastikan peserta dan kursus sudah sesuai sebelum menyimpan pendaftaran.
                </div>

                {{-- Pesan Error --}}
                @if ($errors->any())
                    <div class="alert alert-danger mt-3">
                        <strong>Periksa kembali data Anda!</strong>

                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Tombol --}}
                <div class="enrollment-actions">

                    <a href="{{ url('/') }}" class="enrollment-back">
                        Kembali
                    </a>

                    <button type="submit" class="enrollment-submit">
                        Simpan Enrollment <span>→</span>
                    </button>

                </div>

            </form>
        </div>

        {{-- Footer --}}
        <div class="enrollment-footer">
            © {{ date('Y') }} KursusKu. Belajar dan berkembang bersama.
        </div>

    </div>
</div>

@endsection
