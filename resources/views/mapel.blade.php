@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold text-primary">Mata Pelajaran RPL</h1>
        <p class="text-muted">
            Mata pelajaran yang dipelajari di Jurusan Rekayasa Perangkat Lunak.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h4 class="text-primary">💻 Pemrograman Dasar</h4>
                    <p>Mempelajari dasar-dasar logika pemrograman dan algoritma.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h4 class="text-success">🌐 Pemrograman Web</h4>
                    <p>Membuat website menggunakan HTML, CSS, JavaScript, PHP, dan Laravel.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h4 class="text-danger">🗄 Basis Data</h4>
                    <p>Belajar mengelola database menggunakan MySQL dan SQL.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h4 class="text-warning">📱 Pemrograman Mobile</h4>
                    <p>Mengembangkan aplikasi Android menggunakan Android Studio.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h4 class="text-info">🎨 Desain UI/UX</h4>
                    <p>Merancang tampilan aplikasi yang menarik dan mudah digunakan.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h4 class="text-secondary">⚙ Rekayasa Perangkat Lunak</h4>
                    <p>Mempelajari analisis, perancangan, dan pengembangan perangkat lunak.</p>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection