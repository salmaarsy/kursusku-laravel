@extends('layouts.app')

@section('title', 'Pendaftaran Publik - KursusKu')

@section('content')
<div class="container py-5" style="max-width: 850px">
    <div class="mb-4">
        <span class="section-label">PENDAFTARAN PESERTA</span>
        <h1 class="mt-2">Pendaftaran Publik Kursus</h1>
        <p class="text-muted">Isi formulir berikut untuk mendaftar kursus tanpa harus membuat akun atau login.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger"><strong>Pendaftaran belum berhasil.</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            @if($courses->isEmpty())
                <div class="alert alert-warning mb-0">Belum ada kursus berstatus Open yang menerima pendaftaran.</div>
            @else
            <form method="POST" action="{{ route('public-registration.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="course_id" class="form-label">Course <span class="text-danger">*</span></label>
                    <select name="course_id" id="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                        <option value="">-- Pilih kursus --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>{{ $course->name }} ({{ $course->code }})</option>
                        @endforeach
                    </select>
                    @error('course_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control" maxlength="100" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control" maxlength="120" required>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">No. HP</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="form-control" maxlength="20">
                </div>
                <div class="mb-4">
                    <label for="photo" class="form-label">Foto Participant (JPG/JPEG/PNG/WEBP)</label>
                    <input type="file" name="photo" id="photo" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    <div class="form-text">Opsional, maksimal 2 MB.</div>
                </div>
                <button type="submit" class="btn btn-purple"><i class="fas fa-paper-plane me-2"></i>Daftar</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
