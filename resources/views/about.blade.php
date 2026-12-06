<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Klinik Bhakti Sehat Persada</title>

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

        /* NAVBAR */
        .navbar {
            background: #ffffff;
            padding: 16px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.04);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .logo-klinik {
            width: 60px;
            height: 60px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .brand-text h2 {
            color: #146c43;
            font-size: 21px;
            line-height: 1.4;
        }

        .brand-text p {
            color: #718078;
            font-size: 13px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .nav-menu a {
            color: #34443a;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: #198754;
        }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, #146c43, #198754);
            color: #ffffff;
            text-align: center;
            padding: 38px 20px;
        }

        .hero h1 {
            font-size: 30px;
            margin-bottom: 5px;
        }

        .hero p {
            color: #e4f5e9;
            font-size: 14px;
        }

        /* KONTEN UTAMA */
        .container {
            width: 84%;
            max-width: 1100px;
            margin: 35px auto 50px;
        }

        .intro {
            text-align: center;
            margin-bottom: 25px;
        }

        .intro h2 {
            color: #146c43;
            font-size: 24px;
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
            border: 1px solid #e3eee6;
            border-radius: 14px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(20, 108, 67, 0.06);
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

        /* KEUNGGULAN WEBSITE */
        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: 18px;
        }

        .feature {
            background: #e8f5ec;
            border-radius: 12px;
            padding: 20px;
            border-bottom: 3px solid #198754;
            transition: 0.3s;
        }

        .feature:hover {
            transform: translateY(-3px);
            background: #ddf0e3;
        }

        .feature h3 {
            color: #146c43;
            font-size: 17px;
            margin-bottom: 8px;
        }

        .feature p {
            font-size: 13px;
            text-align: left;
        }

        /* HUBUNGI KAMI */
        .contact-section {
            margin-top: 38px;
        }

        .contact-heading {
            text-align: center;
            margin-bottom: 22px;
        }

        .contact-heading h2 {
            color: #146c43;
            font-size: 25px;
            margin-bottom: 6px;
        }

        .contact-heading p {
            color: #68776d;
            font-size: 14px;
            max-width: 600px;
            margin: auto;
        }

        .contact-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .contact-card {
            background: #ffffff;
            border: 1px solid #e3eee6;
            border-radius: 16px;
            padding: 28px 22px;
            text-align: center;
            box-shadow: 0 5px 18px rgba(20, 108, 67, 0.06);
            transition: 0.3s;
        }

        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 9px 24px rgba(20, 108, 67, 0.12);
        }

        .contact-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 28px;
        }

        .whatsapp-icon {
            background: #e1f6e8;
        }

        .instagram-icon {
            background: #fce7f3;
        }

        .contact-card h3 {
            color: #146c43;
            font-size: 19px;
            margin-bottom: 7px;
        }

        .contact-card p {
            color: #68776d;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .contact-button {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.3s;
        }

        .whatsapp-button {
            background: #198754;
            color: #ffffff;
        }

        .whatsapp-button:hover {
            background: #146c43;
        }

        .instagram-button {
            background: #c13584;
            color: #ffffff;
        }

        .instagram-button:hover {
            background: #a3296f;
        }

        .contact-note {
            margin-top: 15px;
            text-align: center;
            font-size: 12px;
            color: #849087;
        }

        /* FOOTER */
        .footer {
            background: #105536;
            color: #e4f5e9;
            text-align: center;
            padding: 18px;
            font-size: 13px;
        }

        /* RESPONSIVE TABLET */
        @media (max-width: 900px) {
            .navbar {
                padding: 16px 5%;
            }

            .brand-text h2 {
                font-size: 18px;
            }

            .nav-menu {
                gap: 16px;
            }

            .container {
                width: 90%;
            }

            .features {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* RESPONSIVE HP */
        @media (max-width: 700px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
                padding: 16px 5%;
            }

            .logo-klinik {
                width: 50px;
                height: 50px;
            }

            .brand-text h2 {
                font-size: 17px;
            }

            .brand-text p {
                font-size: 12px;
            }

            .nav-menu {
                gap: 16px;
            }

            .nav-menu a {
                font-size: 13px;
            }

            .hero {
                padding: 28px 15px;
            }

            .hero h1 {
                font-size: 25px;
            }

            .container {
                width: 90%;
                margin-top: 25px;
            }

            .intro h2,
            .contact-heading h2 {
                font-size: 21px;
            }

            .features,
            .contact-cards {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 20px;
            }

            .contact-card {
                padding: 24px 18px;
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
                <p>Pelayanan Kesehatan Terpercaya</p>
            </div>
        </div>

        <nav class="nav-menu">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/profile') }}">Profile</a>
            <a href="{{ url('/pelayanan') }}">Pelayanan</a>
            <a href="{{ url('/about') }}" class="active">About</a>
            <a href="{{ url('/login') }}">Admin</a>
        </nav>

    </header>

    <!-- HERO -->
    <section class="hero">
        <h1>Tentang Kami</h1>
        <p>Mengenal tujuan dan manfaat website Klinik Bhakti Sehat Persada</p>
    </section>

    <!-- KONTEN UTAMA -->
    <main class="container">

        <section class="intro">
            <h2>Informasi Kesehatan dalam Satu Tempat</h2>
            <p>
                Kenali layanan kesehatan yang tersedia dengan lebih mudah.
            </p>
        </section>

        <section class="card">
            <h2>Tentang Website</h2>
            <p>
                Website Klinik Bhakti Sehat Persada dibuat sebagai media
                informasi untuk membantu masyarakat mengenal berbagai
                pelayanan kesehatan yang tersedia. Pengunjung dapat
                melihat nama layanan, deskripsi, harga, jam pelayanan,
                dan status layanan melalui halaman Pelayanan.
            </p>
        </section>

        <section class="card">
            <h2>Tujuan Website</h2>
            <p>
                Website ini bertujuan menyajikan informasi pelayanan
                kesehatan secara jelas, rapi, dan mudah diakses.
                Dengan adanya website ini, pengunjung diharapkan dapat
                memperoleh gambaran mengenai layanan pasien umum,
                laboratorium, dan poli gigi sebelum mencari informasi
                lebih lanjut.
            </p>
        </section>

        <section class="card">
            <h2>Keunggulan Website</h2>

            <div class="features">

                <div class="feature">
                    <h3>Informasi Jelas</h3>
                    <p>
                        Informasi nama dan deskripsi pelayanan disajikan
                        secara terstruktur.
                    </p>
                </div>

                <div class="feature">
                    <h3>Mudah Diakses</h3>
                    <p>
                        Menu website memudahkan pengunjung menemukan
                        halaman yang dibutuhkan.
                    </p>
                </div>

                <div class="feature">
                    <h3>Informasi Terpadu</h3>
                    <p>
                        Informasi harga, jam pelayanan, dan status layanan
                        tersedia pada halaman Pelayanan.
                    </p>
                </div>

            </div>
        </section>

        <!-- HUBUNGI KAMI -->
        <section class="contact-section">

            <div class="contact-heading">
                <h2>Hubungi Kami</h2>
                <p>
                    Ada pertanyaan mengenai layanan kami?
                    Hubungi atau ikuti media sosial klinik untuk mendapatkan
                    informasi lebih lanjut.
                </p>
            </div>

            <div class="contact-cards">

                <!-- WHATSAPP -->
                <div class="contact-card">

                    <div class="contact-icon whatsapp-icon">
                        💬
                    </div>

                    <h3>WhatsApp</h3>

                    <p>
                        Hubungi kami untuk bertanya mengenai informasi
                        pelayanan kesehatan.
                    </p>

                    <a
                        href="https://wa.me/6281317559727"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="contact-button whatsapp-button"
                    >
                        Chat WhatsApp
                    </a>

                </div>

                <!-- INSTAGRAM -->
                <div class="contact-card">

                    <div class="contact-icon instagram-icon">
                        📷
                    </div>

                    <h3>Instagram</h3>

                    <p>
                        Ikuti media sosial kami untuk melihat informasi
                        dan kabar terbaru dari klinik.
                    </p>

                    <a
                        href="https://www.instagram.com/bsp.clinic/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="contact-button instagram-button"
                    >
                        Kunjungi Instagram
                    </a>

                </div>

            </div>

            <p class="contact-note">
                Silakan gunakan kontak resmi Klinik Bhakti Sehat Persada
                untuk memperoleh informasi yang akurat.
            </p>

        </section>

    </main>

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
