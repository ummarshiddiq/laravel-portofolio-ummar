<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - {{ $profile->Portofolio Ummar Shiddiq }}</title>

    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
</head>
<body>

<header>
    <div class="container navbar">
        <a href="{{ route('home') }}" class="logo">Ummar Shiddiq</span></a>

        <nav>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('about') }}">Tentang Saya</a>
            <a href="{{ route('projects') }}">Proyek</a>
            <a href="{{ route('contact') }}">Kontak</a>
        </nav>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer>
    <div class="container">
        <p>
            ©{{ date('Y') }} {{ $profile->Ummar Shiddiq }}.
            {{ $profile->Website Portofolio Laravel Menggunakan PHP dan MySQL }}.
        </p>
    </div>
</footer>

</body>
</html>