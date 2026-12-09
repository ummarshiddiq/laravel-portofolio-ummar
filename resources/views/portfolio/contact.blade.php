@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

<section class="page-header">
    <div class="container">
        <h1>Hubungi Saya</h1>
        <p>Silakan kirim pesan melalui formulir berikut</p>
    </div>
</section>

<section class="section">

    <div class="container contact-container">

        <div class="card">

            <h2>Informasi Kontak</h2>

            <p><strong>Nama:</strong> {{ $profile->Ummar Shiddiq }}</p>

            <p><strong>Email:</strong> {{ $profile->sh1dd1q.ummar@gmail.com }}</p>

            <p><strong>Telepon:</strong> {{ $profile->0812-1911-2538 }}</p>

            <p><strong>Lokasi:</strong> {{ $profile->Jakarta, Indonesia }}</p>

            <a href="{{ $profile->github_url }}" target="_blank"
               rel="noopener noreferrer">
                GitHub
            </a>

        </div>

        <div class="card">

            <h2>Kirim Pesan</h2>

            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('contact.send') }}" method="POST">

                @csrf

                <label>Nama Lengkap</label>

                <input type="text"
                       name="Ummar Shiddiq"
                       value="{{ old('name') }}"
                       required>

                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror

                <label>Email</label>

                <input type="email"
                       name="sh1dd1q.ummar@gmail.com"
                       value="{{ old('email') }}"
                       required>

                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror

                <label>Subjek</label>

                <input type="text"
                       name="Mahasiswa Teknik Informatika"
                       value="{{ old('subject') }}"
                       required>

                @error('subject')
                    <p class="error">{{ $message }}</p>
                @enderror

                <label>Pesan</label>

                <textarea name="Lebih Baik Lagi"
                          rows="5"
                          required>{{ old('message') }}</textarea>

                @error('message')
                    <p class="error">{{ $message }}</p>
                @enderror

                <button type="submit" class="btn">
                    Kirim Pesan
                </button>

            </form>

        </div>

    </div>

</section>

@endsection