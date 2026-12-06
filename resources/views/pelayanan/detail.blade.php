<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pelayanan - Klinik Bhakti Sehat Persada</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f8f5;
            color: #34443a;
            line-height: 1.7;
        }

        .navbar {
            background: white;
            padding: 17px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            box-shadow: 0 2px 12px #173c2410;
        }

        .brand h2 {
            font-size: 21px;
            color: #176b45;
        }

        .brand p {
            font-size: 13px;
            color: #77847b;
        }

        .nav-menu {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        .nav-menu a {
            text-decoration: none;
            color: #34443a;
            font-size: 14px;
            font-weight: bold;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: #198754;
        }

        .container {
            width: 84%;
            max-width: 1200px;
            margin: 45px auto;
        }

        .back-button {
            display: inline-block;
            background: #176b45;
            color: white;
            text-decoration: none;
            padding: 10px 17px;
            border-radius: 7px;
            margin-bottom: 25px;
        }

        .back-button:hover {
            background: #104d34;
        }

        .detail-card {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 35px;
            align-items: center;
            background: white;
            padding: 28px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(28, 75, 45, 0.07);
        }

        .detail-image {
            width: 100%;
            height: 430px;
            object-fit: cover;
            border-radius: 10px;
            display: block;
            background: #e5f2e8;
        }

        .category {
            display: inline-block;
            background: #e7f4ea;
            color: #176b45;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .detail-content h1 {
            color: #176b45;
            font-size: 34px;
            line-height: 1.3;
            margin-bottom: 15px;
        }

        .description {
            color: #69766d;
            margin-bottom: 22px;
        }

        .info-box {
            border-top: 1px solid #e3ece5;
            padding-top: 18px;
        }

        .info-row {
            margin-bottom: 13px;
        }

        .info-label {
            color: #748078;
            font-size: 13px;
        }

        .info-value {
            font-size: 16px;
            font-weight: bold;
        }

        .price {
            color: #198754;
            font-size: 25px;
        }

        .status {
            color: #198754;
        }

        .footer {
            background: #104d34;
            color: #e5f2e9;
            text-align: center;
            padding: 22px;
            font-size: 13px;
            margin-top: 60px;
        }

        @media (max-width: 800px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .detail-card {
                grid-template-columns: 1fr;
            }

            .detail-image {
                height: 300px;
            }

            .container {
                width: 90%;
            }

            .detail-content h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="brand">
        <h2>Klinik Bhakti Sehat Persada</h2>
        <p>Pelayanan Kesehatan Terpercaya</p>
    </div>

    <nav class="nav-menu">
        <a href="/">Home</a>
        <a href="/profile">Profile</a>
        <a href="{{ route('pelayanan.index') }}" class="active">Pelayanan</a>
        <a href="/about">About</a>
    </nav>
</header>

<main class="container">

    <a href="{{ route('pelayanan.index') }}" class="back-button">
        &larr; Kembali ke Daftar Pelayanan
    </a>

    <section class="detail-card">

        <div>
            @php
                $daftarFoto = [
                    'Pemeriksaan Umum' => 'PEMERIKSAAN UMUM.jpg',
                    'Konsultasi Dokter Umum' => 'KONSULTASI DOKTER UMUM.jpg',
                    'Pemeriksaan Tekanan Darah' => 'TEKANAN DARAH.jpg',
                    'Pemeriksaan Kesehatan Dasar' => 'PEMERIKSAAN KESEHATAN DASAR.jpg',
                    'Pemeriksaan Gula Darah' => 'PEMERIKSAAN GULA DARAH.jpg',
                    'Pemeriksaan Kolesterol' => 'PEMERIKSAAN KOLESTROL.jpg',
                    'Pemeriksaan Asam Urat' => 'PEMERIKSAAN ASAM URAT.jpg',
                    'Pemeriksaan Gigi' => 'PEMERIKSAAN GIGI.jpg',
                    'Konsultasi Gigi' => 'konsultasi gigi.jpg',
                    'Perawatan Gigi' => 'PERAWATAN GIGI.jpg',
                ];

                $namaFoto = $daftarFoto[$pelayanan->nama]
                    ?? $pelayanan->gambar;
            @endphp

            <img
                src="{{ asset('images/' . $namaFoto) }}"
                alt="{{ $pelayanan->nama }}"
                class="detail-image"
            >
        </div>

        <div class="detail-content">

            <span class="category">
                {{ $pelayanan->kategori }}
            </span>

            <h1>{{ $pelayanan->nama }}</h1>

            <p class="description">
                {{ $pelayanan->deskripsi }}
            </p>

            <div class="info-box">

                <div class="info-row">
                    <p class="info-label">Harga Pelayanan</p>
                    <p class="info-value price">
                        {{ $pelayanan->harga }}
                    </p>
                </div>

                <div class="info-row">
                    <p class="info-label">Jam Pelayanan</p>
                    <p class="info-value">
                        {{ $pelayanan->jam_pelayanan }}
                    </p>
                </div>

                <div class="info-row">
                    <p class="info-label">Status Pelayanan</p>
                    <p class="info-value status">
                        {{ $pelayanan->status }}
                    </p>
                </div>

            </div>
        </div>

    </section>

</main>

<footer class="footer">
    &copy; 2026 <strong>Klinik Bhakti Sehat Persada</strong>.
    Informasi pelayanan kesehatan.
</footer>

</body>
</html>