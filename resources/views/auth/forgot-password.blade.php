@extends('layouts.app')

@section('title', 'Lupa Password')

@section('content')

<div class="container py-5">
    <div class="card p-4 shadow-sm mx-auto"
         style="max-width: 450px;">

        <h3>Lupa Password?</h3>

        <p>Masukkan email akun Anda untuk menerima
           tautan pengaturan ulang password.</p>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST"
              action="{{ route('password.email') }}">

            @csrf

            <input type="email"
                   name="email"
                   class="form-control mb-3"
                   placeholder="Masukkan email"
                   required>

            <button class="btn btn-primary w-100">
                Kirim Link Reset
            </button>

        </form>
    </div>
</div>

@endsection