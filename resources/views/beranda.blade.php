@extends('layouts.app')

@section('content')

<!-- Hero -->
<div class="hero">
    <div class="container">
        <h1 class="fw-bold display-4">Selamat Datang</h1>

        <p class="lead">
            Website Resmi Jurusan Rekayasa Perangkat Lunak (RPL)
        </p>

        <p>
            Membangun Generasi Programmer, Web Developer, dan Software Engineer
            yang kreatif, inovatif, serta siap menghadapi dunia kerja maupun
            dunia industri.
        </p>

        <a href="/profil" class="btn btn-light btn-lg mt-3">
            Lihat Profil Jurusan
        </a>
    </div>
</div>

<!-- Tentang -->
<div class="container py-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary">Tentang Jurusan RPL</h2>

        <p class="text-muted">
            Rekayasa Perangkat Lunak merupakan salah satu kompetensi keahlian
            yang mempelajari proses pembuatan perangkat lunak, mulai dari
            perancangan, pengembangan, pengujian, hingga pemeliharaan aplikasi.
        </p>
    </div>

    <!-- Visi Misi Prestasi -->
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h2>🎯 Visi</h2>

                    <p>
                        Menjadi jurusan unggulan dalam bidang teknologi
                        informasi yang menghasilkan lulusan profesional,
                        berkarakter, dan siap bersaing di dunia industri.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h2>📖 Misi</h2>

                    <p>
                        Menyelenggarakan pendidikan berbasis teknologi,
                        meningkatkan kompetensi siswa, serta membangun
                        karakter disiplin dan tanggung jawab.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h2>🏆 Prestasi</h2>

                    <p>
                        Meraih berbagai prestasi pada bidang Web Development,
                        LKS, UI/UX Design, dan kompetisi tingkat kabupaten
                        hingga nasional.
                    </p>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Keunggulan -->
<div class="container pb-5">

    <h2 class="text-center text-primary fw-bold mb-4">
        Keunggulan Jurusan
    </h2>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h1>💻</h1>
                    <h5>Pemrograman</h5>
                    <p>Belajar HTML, CSS, JavaScript, PHP dan Laravel.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h1>🗄️</h1>
                    <h5>Database</h5>
                    <p>Mengelola database menggunakan MySQL.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h1>📱</h1>
                    <h5>Mobile App</h5>
                    <p>Membuat aplikasi Android yang modern.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h1>🌐</h1>
                    <h5>Web Developer</h5>
                    <p>Mengembangkan website yang responsif dan interaktif.</p>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Statistik -->
<div class="container pb-5">

    <h2 class="text-center fw-bold text-primary mb-4">
        Statistik Jurusan
    </h2>

    <div class="row text-center">

        <div class="col-md-3 mb-3">
            <div class="card shadow">
                <div class="card-body">
                    <h1 class="text-primary">250+</h1>
                    <h5>Siswa Aktif</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow">
                <div class="card-body">
                    <h1 class="text-success">15</h1>
                    <h5>Guru Produktif</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow">
                <div class="card-body">
                    <h1 class="text-warning">20+</h1>
                    <h5>Prestasi</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow">
                <div class="card-body">
                    <h1 class="text-danger">100%</h1>
                    <h5>Siap Kerja</h5>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection