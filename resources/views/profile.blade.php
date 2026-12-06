<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Klinik - Bhakti Sehat Persada</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f9f5;
            color: #33443a;
            line-height: 1.7;
        }

        /* HEADER PROFIL */
        .hero {
            background: linear-gradient(135deg, #146c43, #198754);
            color: white;
            padding: 38px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }

        .hero p {
            font-size: 14px;
            color: #e4f5e9;
        }

        /* KONTEN UTAMA */
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 35px auto 50px;
        }

        .intro {
            text-align: center;
            margin-bottom: 28px;
        }

        .intro h2 {
            color: #146c43;
            font-size: 25px;
            margin-bottom: 5px;
        }

        .intro p {
            color: #68776d;
            font-size: 14px;
        }

        /* KARTU INFORMASI */
        .card {
            background: #ffffff;
            padding: 25px;
            border-radius: 14px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(20, 108, 67, 0.06);
            border: 1px solid #e3eee6;
            border-left: 4px solid #198754;
        }

        .card h2 {
            color: #146c43;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .card p {
            color: #5e6c63;
            font-size: 14px;
            text-align: justify;
        }

        /* KARTU JENIS LAYANAN */
        .values {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-top: 18px;
        }

        .value-item {
            background: #e8f5ec;
            padding: 20px;
            border-radius: 10px;
            border-bottom: 3px solid #198754;
            transition: transform 0.3s, background 0.3s;
        }

        .value-item:hover {
            transform: translateY(-3px);
            background: #ddf0e3;
        }

        .value-item h3 {
            color: #146c43;
            margin-bottom: 8px;
            font-size: 17px;
        }

        .value-item p {
            font-size: 13px;
            text-align: left;
        }

        /* FOOTER */
        .footer {
            background: #105536;
            color: #e4f5e9;
            text-align: center;
            padding: 20px;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .values {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .hero {
                padding: 30px 15px;
            }

            .hero h1 {
                font-size: 24px;
            }

            .container {
                width: 90%;
                margin: 28px auto 40px;
            }

            .intro h2 {
                font-size: 21px;
            }

            .values {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR UTAMA -->
    @include('layouts.navbar')

    <!-- HEADER PROFIL -->
    <section class="hero">
        <h1>Profil Klinik</h1>
        <p>Mengenal lebih dekat Klinik Bhakti Sehat Persada</p>
    </section>

    <!-- KONTEN PROFIL -->
    <main class="container">

        <section class="intro">
            <h2>Tentang Klinik Kami</h2>
            <p>
                Mengenal layanan dan komitmen kami dalam memberikan
                informasi kesehatan.
            </p>
        </section>

        <section class="card">
            <h2>Siapa Kami?</h2>
            <p>
                Klinik Bhakti Sehat Persada merupakan website informasi
                pelayanan kesehatan yang menyajikan informasi mengenai
                layanan pasien umum, laboratorium, dan poli gigi.
                Website ini dirancang untuk membantu pengunjung mengenal
                jenis pelayanan, deskripsi layanan, harga, serta jam
                pelayanan yang tersedia.
            </p>
        </section>

        <section class="card">
            <h2>Visi</h2>
            <p>
                Menjadi penyedia informasi pelayanan kesehatan yang mudah
                diakses, informatif, dan membantu masyarakat mengenal
                berbagai layanan kesehatan yang tersedia.
            </p>
        </section>

        <section class="card">
            <h2>Misi</h2>
            <p>
                Menyediakan informasi pelayanan kesehatan secara jelas,
                menyajikan informasi harga dan jam pelayanan, serta
                memudahkan pengunjung menemukan layanan yang sesuai
                dengan kebutuhannya.
            </p>
        </section>

        <section class="card">
            <h2>Layanan Kami</h2>

            <div class="values">

                <div class="value-item">
                    <h3>Pasien Umum</h3>
                    <p>
                        Informasi pemeriksaan kesehatan umum dan konsultasi
                        untuk membantu mengetahui kondisi kesehatan.
                    </p>
                </div>

                <div class="value-item">
                    <h3>Laboratorium</h3>
                    <p>
                        Informasi layanan pemeriksaan laboratorium untuk
                        mendukung pemeriksaan kesehatan.
                    </p>
                </div>

                <div class="value-item">
                    <h3>Poli Gigi</h3>
                    <p>
                        Informasi pemeriksaan dan perawatan kesehatan
                        gigi serta mulut.
                    </p>
                </div>

            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <p>
            &copy; 2026 <strong>Klinik Bhakti Sehat Persada</strong>.
            Informasi pelayanan kesehatan.
        </p>
    </footer>

</body>
</html>
