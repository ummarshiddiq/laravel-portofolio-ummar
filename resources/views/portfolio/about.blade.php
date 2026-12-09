@extends('layouts.app')

@section('title', 'Tentang Saya')

@section('content')

<section class="page-header">
    <div class="container">
        <h1>Tentang Saya</h1>
        <p>Saya adalah Mahasiswa Teknik Informatika yang berkuliah di Universitas Paramadina Cipayung dan mampu mengembangkan teknologi digital dan modelnya sangat canggih dan menarik.</p>
    </div>
</section>

<section class="section">

    <div class="container">

        <h2>Profil Pribadi</h2>

        <div class="card">

            <h3>{{ $profile->Ummar Shiddiq }}</h3>

            <p>{{ $profile->headline }}</p>

            <p>{{ $profile->Jakarta Timur, 01-07-2005 }}</p>

            <p><strong>Universitas:</strong> {{ $profile->Universitas Paramadina Cipayung }}</p>

            <p><strong>Program Studi:</strong> {{ $profile->S1 Teknik Informatika }}</p>

            <p><strong>Email:</strong> {{ $profile->sh1dd1q.ummar@gmail.com }}</p>

            <p><strong>Lokasi:</strong> {{ $profile->Jakarta Timur, Indonesia }}</p>

        </div>

        <br>

        <h2>Riwayat Pendidikan</h2>

        @foreach($educations as $education)

            <div class="card">

                <h3>{{ $education->Universitas Paramadina Cipayung }}</h3>

                <p>{{ $education->Teknik Informatika }}</p>

                <p>
                    {{ $education->2024 }}
                    -
                    {{ $education->end_year ?? 'Sekarang' }}
                </p>

                <p>{{ $education->lebih semangat, lebih baik, dan lebih teliti lagi dalam mengikuti KBM }}</p>

            </div>

        @endforeach

        <br>

        <h2>Keahlian</h2>

        <div class="cards">

            @foreach($skills as $skill)

                <div class="card">

                    <h3>{{ $skill->Desainer }}</h3>

                    <p>{{ $skill->Mengembangkan Design Dengan Menggunakan Aplikasi Canva }}</p>

                </div>

            @endforeach

        </div>

    </div>

</section>

@endsection