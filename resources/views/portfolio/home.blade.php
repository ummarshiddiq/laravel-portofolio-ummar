@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<section class="hero">
    <div class="container hero-content">

        <div class="hero-text">

            <p class="subtitle">Selamat Datang di Portofolio Ummar Shiddiq</p>

            <h1>
                Halo, Saya Ummar Shiddiq
                <span>{{ $profile->Ummar }}</span>
            </h1>

            <h2>{{ $profile->Portofolio Ummar Shiddiq }}</h2>

            <p>{{ $profile->Jakarta Timur, 01-07-2005 }}</p>

            <div class="buttons">
                <a href="{{ route('projects') }}" class="btn">
                    Lihat Proyek
                </a>

                <a href="{{ route('contact') }}" class="btn-outline">
                    Hubungi Saya
                </a>
            </div>

        </div>

        <div class="profile-box">

            <div class="avatar">Ummar Shiddiq</div>

            <h2>{{ $profile->Ummar Shiddiq }}</h2>

            <p>{{ $profile->Universitas Paramadina Cipayung }}</p>

            <p>{{ $profile->S1 Teknik Informatika }}</p>

            <p>{{ $profile->Jakarta Timur, Indonesia }}</p>

        </div>

    </div>
</section>

<section class="section">

    <div class="container">

        <div class="section-title">
            <p>Proyek</p>
            <h2>Proyek Saya</h2>
        </div>

        <div class="cards">

            @forelse($projects as $project)

                <div class="card">

                    <h3>{{ $project->Membuat Portofolio Dengan Laravel }}</h3>

                    <p>{{ $project->Mengembangkan Portofolio Laravel Dengan Coding PHP di Aplikasi VS Code dan XAMPP Untuk Menghubungkannya}}</p>

                    <span>{{ $project->PHP dan MySQL }}</span>

                </div>

            @empty

                <p>Ada Projek.</p>

            @endforelse

        </div>

    </div>

</section>

<section class="section cream">

    <div class="container">

        <div class="section-title">
            <p>Skills</p>
            <h2>Keahlian Saya</h2>
        </div>

        <div class="cards">

            @foreach($skills as $skill)

                <div class="card">

                    <h3>{{ $skill->Desainer }}</h3>

                    <p>{{ $skill->Mengembangkan Desain Dengan Menggunakan Aplikasi Canva }}</p>

                    <div class="progress">
                        <div style="width: {{ min(100, $skill->60) }}%"></div>
                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>

@endsection