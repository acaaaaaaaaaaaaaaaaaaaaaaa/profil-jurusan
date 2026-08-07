@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Guru Rekayasa Perangkat Lunak</h1>
        <p class="text-muted">Daftar Guru Produktif Jurusan RPL</p>
    </div>

    <div class="row g-4">

        <!-- Guru 1 -->
        <div class="col-md-4">
            <div class="card shadow border-0 h-100 text-center p-4">

                <img src="{{ asset('images/pa-rizal.png') }}"
                    class="rounded-circle mx-auto mb-3"
                    width="150"
                    height="150"
                    style="object-fit: cover;">

                <h4 class="fw-bold">Rizal Suyaman, S.Kom.</h4>
                <p class="text-primary">Guru Produktif RPL</p>

                <p class="text-muted">
                    Mengampu mata pelajaran Pemrograman Web,
                    Basis Data, dan Laravel.
                </p>

            </div>
        </div>

        <!-- Guru 2 -->
        <div class="col-md-4">
            <div class="card shadow border-0 h-100 text-center p-4">

                <img src="{{ asset('images/pa-dz.png') }}"
                    class="rounded-circle mx-auto mb-3"
                    width="150"
                    height="150"
                    style="object-fit: cover;">

                <h4 class="fw-bold">Taufik Dzikri Pangestu, S.Pd.</h4>
                <p class="text-primary">Guru Produktif RPL</p>

                <p class="text-muted">
                    Mengampu mata pelajaran UI/UX,
                    Pemrograman Mobile, dan Desain Sistem.
                </p>

            </div>
        </div>

        <!-- Guru 3 -->
        <div class="col-md-4">
            <div class="card shadow border-0 h-100 text-center p-4">

                <img src="{{ asset('images/bu-retno.jpg') }}"
                    class="rounded-circle mx-auto mb-3"
                    width="150"
                    height="150"
                    style="object-fit: cover;">

                <h4 class="fw-bold">Retno Novia Andriani, S.Kom.</h4>
                <p class="text-primary">Guru Produktif RPL</p>

                <p class="text-muted">
                    Mengampu mata pelajaran Rekayasa
                    Perangkat Lunak dan Manajemen Proyek.
                </p>

            </div>
        </div>

    </div>

</div>

@endsection