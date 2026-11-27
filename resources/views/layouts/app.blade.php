<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'KursusKu')</title>

    {{-- CSS dan JavaScript Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- CSS Tambahan Setiap Halaman --}}
    @yield('styles')
</head>

<body>

    {{-- NAVBAR --}}
    @include('partials.navbar')

    {{-- KONTEN HALAMAN --}}
    <main>
        @yield('content')
    </main>

</body>
</html>
