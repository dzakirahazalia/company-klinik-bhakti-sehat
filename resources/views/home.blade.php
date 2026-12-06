<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Klinik Bhakti Sehat Persada</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f9f5;
            color: #344a3a;
            line-height: 1.7;
        }

        /* NAVBAR */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 5%;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-klinik {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .brand-text h2 {
            font-size: 20px;
            color: #237447;
            line-height: 1.3;
        }

        .brand-text p {
            font-size: 12px;
            color: #718477;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-menu a {
            text-decoration: none;
            color: #344a3a;
            font-weight: bold;
            transition: 0.3s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: #21834b;
        }

        /* HERO */
        .hero {
            min-height: 430px;
            padding: 70px 8%;
            display: flex;
            align-items: center;
            background:
                linear-gradient(
                    90deg,
                    rgba(13, 70, 39, 0.88),
                    rgba(13, 70, 39, 0.40)
                ),
                url("{{ asset('images/latar belakang.jpg') }}");
            background-size: cover;
            background-position: center;
            color: white;
        }

        .hero-content {
            max-width: 650px;
        }

        .hero h1 {
            font-size: 42px;
            line-height: 1.25;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 17px;
            margin-bottom: 28px;
        }

        .btn {
            display: inline-block;
            background: #ffffff;
            color: #237447;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #e3f2e8;
        }

        /* INFORMASI */
        .section {
            padding: 55px 8%;
            text-align: center;
        }

        .section h2 {
            font-size: 30px;
            color: #237447;
            margin-bottom: 12px;
        }

        .section-intro {
            max-width: 700px;
            margin: 0 auto 30px;
            color: #647568;
        }

        .info-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            margin-top: 30px;
        }

        .info-card {
            background: #ffffff;
            padding: 28px 22px;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
        }

        .info-card h3 {
            color: #237447;
            margin-bottom: 10px;
        }

        .info-card p {
            color: #647568;
            font-size: 14px;
        }

        .section-button {
            margin-top: 30px;
        }

        .section-button .btn {
            background: #237447;
            color: #ffffff;
        }

        .section-button .btn:hover {
            background: #185b35;
        }

        /* FOOTER */
        footer {
            background: #1f6039;
            color: #ffffff;
            text-align: center;
            padding: 20px;
            margin-top: 20px;
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .nav-menu {
                flex-wrap: wrap;
                gap: 15px;
            }

            .hero {
                min-height: 350px;
                padding: 45px 6%;
            }

            .hero h1 {
                font-size: 32px;
            }

            .info-container {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 40px 6%;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <div class="brand">

            <img
                src="{{ asset('images/logo.jpg') }}"
                alt="Logo Klinik Bhakti Sehat Persada"
                class="logo-klinik"
            >

            <div class="brand-text">
                <h2>Klinik Bhakti Sehat Persada</h2>
                <p>Pelayanan Kesehatan untuk Anda</p>
            </div>

        </div>

        <nav class="nav-menu">

            <a href="{{ url('/') }}"
               class="{{ request()->is('/') ? 'active' : '' }}">
                Home
            </a>

            <a href="{{ url('/profile') }}"
               class="{{ request()->is('profile') ? 'active' : '' }}">
                Profile
            </a>

            <a href="{{ url('/pelayanan') }}"
               class="{{ request()->is('pelayanan*') ? 'active' : '' }}">
                Pelayanan
            </a>

            <a href="{{ url('/about') }}"
               class="{{ request()->is('about') ? 'active' : '' }}">
                About
            </a>

            <a href="{{ url('/artikel') }}"
               class="{{ request()->is('artikel*') ? 'active' : '' }}">
                Artikel
            </a>

            <a href="{{ route('login') }}">
                Admin
            </a>

        </nav>

    </header>

    <!-- HERO -->
    <section class="hero">

        <div class="hero-content">

            <h1>
                Selamat Datang di Klinik Bhakti Sehat Persada
            </h1>

            <p>
                Kami hadir untuk membantu menjaga kesehatan Anda dan keluarga
                melalui pelayanan kesehatan yang ramah, nyaman, dan berkualitas.
            </p>

            <a href="{{ url('/pelayanan') }}" class="btn">
                Lihat Layanan Kami
            </a>

        </div>

    </section>

    <!-- INFORMASI -->
    <section class="section">

        <h2>Mengapa Memilih Kami?</h2>

        <p class="section-intro">
            Klinik Bhakti Sehat Persada berkomitmen memberikan pelayanan
            kesehatan yang mengutamakan kenyamanan dan kebutuhan pasien.
        </p>

        <div class="info-container">

            <div class="info-card">

                <h3>Pelayanan Ramah</h3>

                <p>
                    Memberikan pelayanan dengan sikap ramah, sopan,
                    dan memperhatikan kebutuhan setiap pasien.
                </p>

            </div>

            <div class="info-card">

                <h3>Pelayanan Kesehatan</h3>

                <p>
                    Menyediakan informasi dan pilihan layanan kesehatan
                    sesuai dengan pelayanan yang tersedia di klinik.
                </p>

            </div>

            <div class="info-card">

                <h3>Nyaman dan Terpercaya</h3>

                <p>
                    Mengutamakan kenyamanan pasien selama mendapatkan
                    pelayanan di Klinik Bhakti Sehat Persada.
                </p>

            </div>

        </div>

        <div class="section-button">

            <a href="{{ url('/profile') }}" class="btn">
                Tentang Klinik Kami
            </a>

        </div>

    </section>

    <!-- FOOTER -->
    <footer class="footer">

        <p>
            &copy; 2026
            <strong>Klinik Bhakti Sehat Persada</strong>.
            Informasi pelayanan kesehatan.
        </p>

    </footer>

</body>
</html>
