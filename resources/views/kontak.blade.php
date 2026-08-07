@extends('layouts.app')

@section('content')

<div class="container py-5">

    <!-- Judul -->
    <div class="text-center mb-5">
        <h1 class="fw-bold text-primary">Kontak Jurusan</h1>
        <p class="text-muted">
            Hubungi Jurusan Rekayasa Perangkat Lunak apabila memerlukan informasi lebih lanjut.
        </p>
    </div>

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow border-0">

                <div class="card-body p-4">

                    <h4 class="text-primary mb-4">Informasi Kontak</h4>

                    <table class="table table-borderless">

                        <tr>
                            <th width="180">🏫 Nama Jurusan</th>
                            <td>: Rekayasa Perangkat Lunak (RPL)</td>
                        </tr>

                        <tr>
                            <th>🏢 Sekolah</th>
                            <td>: SMK Negeri 1 Subang</td>
                        </tr>

                        <tr>
                            <th>📍 Alamat</th>
                            <td>: Jalan Arief Rahman Hakim No 35, Kabupaten Subang, Jawa Barat 41213.</td>
                        </tr>

                        <tr>
                            <th>📞 Telepon</th>
                            <td>: 0260-411410</td>
                        </tr>

                        <tr>
                            <th>✉️ Email</th>
                            <td>:  info@smkn1subang.sch.id</td>
                        </tr>

                        <tr>
                            <th>🌐 Website</th>
                            <td>: www.smkn1subang.sch.id</td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection