<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel - Klinik Bhakti Sehat Persada</title>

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
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

.container {
    max-width: 1100px;
    width: 100%;
    margin: 40px auto;
    padding: 20px;
    flex: 1;
}

        h1 {
            color: #237447;
            margin-bottom: 10px;
        }

        .deskripsi {
            color: #718477;
            margin-bottom: 30px;
        }

        .artikel-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .artikel-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .artikel-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
        }

        .artikel-content {
            padding: 20px;
        }

        .artikel-content h3 {
            color: #237447;
            margin-bottom: 12px;
        }

        .artikel-content p {
            color: #647568;
            line-height: 1.6;
        }

        .kosong {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 8px;
            color: #777;
        }

footer {
    background: #1f6039;
    color: white;
    text-align: center;
    padding: 20px;
    margin-top: auto;
}
    </style>
</head>

<body>

    @include('layouts.navbar')

    <div class="container">

        <h1>Artikel dan Berita Klinik</h1>

        <p class="deskripsi">
            Informasi kesehatan dan berita terbaru
            dari Klinik Bhakti Sehat Persada.
        </p>

        <div class="artikel-container">

            @forelse($artikels as $artikel)

                <div class="artikel-card">

                    @if($artikel->gambar)
                        <img src="{{ asset('storage/' . $artikel->gambar) }}"
                             alt="{{ $artikel->judul }}">
                    @endif

                    <div class="artikel-content">

                        <h3>{{ $artikel->judul }}</h3>

                        <p>
                            {{ $artikel->isi }}
                        </p>

                    </div>

                </div>

            @empty

                <div class="kosong">
                    Belum ada artikel atau berita yang tersedia.
                </div>

            @endforelse

        </div>

    </div>

    <footer>
        &copy; 2026 Klinik Bhakti Sehat Persada.
    </footer>

</body>
</html>
