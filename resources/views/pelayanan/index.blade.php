<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pelayanan - Klinik Bhakti Sehat Persada</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f8f6;
            font-family: Arial, sans-serif;
        }

        .judul-halaman {
            text-align: center;
            padding: 45px 15px 30px;
        }

        .judul-halaman h2 {
            color: #176b45;
            font-weight: bold;
        }

        .judul-halaman p {
            color: #777;
            font-size: 17px;
        }

        .service-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 3px 8px rgba(0,0,0,0.10);
            transition: 0.3s;
            background: white;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 7px 16px rgba(0,0,0,0.15);
        }

        .service-img {
            width: 100%;
            height: 230px;
            object-fit: cover;
            background: #e9f2ed;
        }

        .card-body {
            padding: 20px;
        }

        .badge-status {
            background: #198754;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
        }

        .badge-nonaktif {
            background: #dc3545;
        }

        .card-title {
            font-size: 21px;
            font-weight: bold;
            margin-top: 15px;
            color: #176b45;
        }

        .card-text {
            color: #555;
            min-height: 55px;
            line-height: 1.5;
        }

        .btn-detail {
            background: #176b45;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 7px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-detail:hover {
            background: #105536;
            color: white;
        }

        .pagination {
            justify-content: center;
            margin-top: 35px;
        }

        .pagination .page-link {
            color: #176b45;
        }

        .pagination .active .page-link {
            background-color: #176b45;
            border-color: #176b45;
            color: white;
        }

        footer {
            margin-top: 60px;
            padding: 22px;
            text-align: center;
            background: white;
            color: #777;
            border-top: 1px solid #ddd;
        }
    </style>
</head>

<body>

    {{-- NAVBAR WEBSITE PUBLIK --}}
    @include('layouts.navbar')

    <div class="container">

        {{-- JUDUL HALAMAN --}}
        <div class="judul-halaman">
            <h2>Pelayanan Klinik</h2>
            <p>
                Temukan berbagai layanan kesehatan yang tersedia
                di Klinik Bhakti Sehat Persada.
            </p>
        </div>

        {{-- DAFTAR PELAYANAN --}}
        <div class="row g-4">

            @forelse($pelayanans as $pelayanan)

                @php
                    $gambar = $pelayanan->gambar;
                    $gambarUrl = null;

                    if (!empty($gambar)) {

                        // Jika gambar berupa URL
                        if (filter_var($gambar, FILTER_VALIDATE_URL)) {

                            $gambarUrl = $gambar;

                        } else {

                            // Membersihkan nama file
                            $namaFile = basename(str_replace('\\', '/', $gambar));

                            // 1. Memeriksa folder public sesuai path database
                            if (file_exists(public_path($gambar))) {

                                $gambarUrl = asset($gambar);

                            }

                            // 2. Memeriksa folder public/images
                            elseif (file_exists(public_path('images/' . $namaFile))) {

                                $gambarUrl = asset('images/' . rawurlencode($namaFile));

                            }

                            // 3. Memeriksa folder storage/app/public
                            elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($gambar)) {

                                $gambarUrl = asset('storage/' . $gambar);

                            }

                            // 4. Mencari nama file tanpa memperhatikan huruf besar/kecil
                            else {

                                $folderGambar = public_path('images');

                                if (is_dir($folderGambar)) {

                                    $daftarGambar = glob($folderGambar . '/*');

                                    foreach ($daftarGambar as $file) {

                                        if (
                                            strtolower(basename($file)) ==
                                            strtolower($namaFile)
                                        ) {
                                            $gambarUrl = asset(
                                                'images/' . rawurlencode(basename($file))
                                            );

                                            break;
                                        }
                                    }
                                }
                            }
                        }
                    }

                    // 5. Jika gambar belum ditemukan, cocokkan berdasarkan nama pelayanan
                    if (!$gambarUrl) {

                        $namaPelayanan = strtolower($pelayanan->nama);

                        $daftarGambarPelayanan = [
                            'pemeriksaan tekanan darah' => 'TEKANAN DARAH.jpg',
                            'pemeriksaan kolesterol' => 'PEMERIKSAAN KOLESTROL.jpg',
                            'pemeriksaan kesehatan dasar' => 'PEMERIKSAAN KESEHATAN DASAR.jpg',
                            'pemeriksaan umum' => 'PEMERIKSAAN UMUM.jpg',
                            'pemeriksaan gula darah' => 'PEMERIKSAAN GULA DARAH.jpg',
                            'pemeriksaan asam urat' => 'PEMERIKSAAN ASAM URAT.jpg',
                            'pemeriksaan gigi' => 'PEMERIKSAAN GIGI.jpg',
                            'konsultasi dokter umum' => 'KONSULTASI DOKTER UMUM.jpg',
                            'konsultasi gigi' => 'konsultasi gigi.jpg',
                            'perawatan gigi' => 'PERAWATAN GIGI.jpg',
                        ];

                        foreach ($daftarGambarPelayanan as $nama => $file) {

                            if (
                                $namaPelayanan == $nama &&
                                file_exists(public_path('images/' . $file))
                            ) {

                                $gambarUrl = asset(
                                    'images/' . rawurlencode($file)
                                );

                                break;
                            }
                        }
                    }

                @endphp

                <div class="col-lg-4 col-md-6 col-12">

                    <div class="card service-card">

                        {{-- GAMBAR PELAYANAN --}}
                        @if($gambarUrl)

                            <img
                                src="{{ $gambarUrl }}"
                                class="service-img"
                                alt="{{ $pelayanan->nama }}"
                            >

                        @else

                            <div class="service-img d-flex align-items-center justify-content-center">
                                <span class="text-muted">
                                    Gambar tidak tersedia
                                </span>
                            </div>

                        @endif

                        <div class="card-body">

                            {{-- STATUS --}}
                            @if(strtolower($pelayanan->status) == 'aktif')

                                <span class="badge-status">
                                    Aktif
                                </span>

                            @else

                                <span class="badge-status badge-nonaktif">
                                    {{ $pelayanan->status }}
                                </span>

                            @endif

                            {{-- NAMA PELAYANAN --}}
                            <h5 class="card-title">
                                {{ $pelayanan->nama }}
                            </h5>

                            {{-- DESKRIPSI --}}
                            <p class="card-text">
                                {{ \Illuminate\Support\Str::limit($pelayanan->deskripsi, 100) }}
                            </p>

                            {{-- INFORMASI PELAYANAN --}}
                            <p class="mb-2">
                                <strong>Kategori:</strong>
                                {{ $pelayanan->kategori }}
                            </p>

                            <p class="mb-2">
                                <strong>Harga:</strong>
                                {{ $pelayanan->harga }}
                            </p>

                            <p class="mb-3">
                                <strong>Jam:</strong>
                                {{ $pelayanan->jam_pelayanan }}
                            </p>

                            {{-- TOMBOL DETAIL --}}
                            <a
                                href="{{ route('pelayanan.show', $pelayanan->id) }}"
                                class="btn-detail"
                            >
                                Lihat Detail
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center py-5">

                    <h5>Belum Ada Data Pelayanan</h5>

                    <p class="text-muted">
                        Informasi pelayanan klinik belum tersedia.
                    </p>

                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-center mt-4">

            {{ $pelayanans->links('pagination::bootstrap-5') }}

        </div>

    </div>

    {{-- FOOTER --}}
    <footer>
        © {{ date('Y') }} Klinik Bhakti Sehat Persada.
        All Rights Reserved.
    </footer>

</body>
</html>
