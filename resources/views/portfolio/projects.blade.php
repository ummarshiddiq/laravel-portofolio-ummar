@extends('layouts.app')

@section('title', 'Proyek')

@section('content')

<section class="page-header">
    <div class="container">
        <h1>Proyek Saya</h1>
        <p>Berikut Beberapa Projek Yang Saya Kerjakan.</p>
    </div>
</section>

<section class="section">

    <div class="container">

        <div class="cards">

            @forelse($projects as $project)

                <div class="card">

                    <h2>{{ $project->Membuat Portofolio Ummar Laravel }}</h2>

                    <p>{{ $project->Mengembangkan Portofolio Laravel Dengan Menggunakan Aplikasi VS Code dan XAMPP MySQL }}</p>

                    <p>
                        <strong>Teknologi :</strong>
                        {{ $project->PHP dan MySQL }}
                    </p>

                    @endif

                </div>

            @empty

                <p>Ada proyek yang ditampilkan.</p>

            @endforelse

        </div>

    </div>

</section>

@endsection