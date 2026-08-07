@extends('layouts.app')

@section('content')

<div class="container py-5">

    <!-- Judul -->
    <div class="text-center mb-5">
        <h1 class="fw-bold text-primary">Profil Jurusan Rekayasa Perangkat Lunak</h1>
        <p class="text-muted">
            Mengenal lebih dekat Jurusan Rekayasa Perangkat Lunak (RPL)
        </p>
    </div>

    <!-- Card Sejarah & Tujuan -->
    <div class="row g-4">

        <div class="col-md-6">
            <div class="card shadow h-100 border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Sejarah Jurusan</h4>
                </div>

                <div class="card-body">
                    <p class="text-justify">
                        Jurusan Rekayasa Perangkat Lunak (RPL) merupakan salah satu
                        kompetensi keahlian yang mempelajari proses pembuatan,
                        pengembangan, serta pemeliharaan perangkat lunak.
                        Jurusan ini membekali siswa dengan kemampuan pemrograman,
                        analisis sistem, desain aplikasi, hingga pengelolaan basis data.
                    </p>
                </div>

            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow h-100 border-0">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Tujuan Jurusan</h4>
                </div>

                <div class="card-body">
                    <ul>
                        <li>
                    </ul>
                </div>

            </div>
        </div>

    </div>

    <!-- Card Kompetensi -->
    <div class="card shadow border-0 mt-5">

        <div class="card-header bg-warning">
            <h4 class="mb-0 text-dark">Kompetensi yang Dipelajari</h4>
        </div>

        <div class="card-body">

            <div class="row text-center">

                <div class="col-md-3 mb-3">
                    <div class="border rounded p-3">
                        <h5>💻 Web Programming</h5>
                        <p>Mempelajari HTML, CSS, JavaScript, PHP, dan Laravel.</p>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="border rounded p-3">
                        <h5>🗄 Database</h5>
                        <p>Mengelola database menggunakan MySQL dan SQL.</p>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="border rounded p-3">
                        <h5>📱 Mobile App</h5>
                        <p>Membuat aplikasi Android menggunakan teknologi modern.</p>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="border rounded p-3">
                        <h5>🎨 UI / UX</h5>
                        <p>Merancang tampilan aplikasi yang menarik dan mudah digunakan.</p>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection