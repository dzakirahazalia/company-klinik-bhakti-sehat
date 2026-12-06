@extends('admin.template')

@section('title', 'Edit Pelayanan')

@section('content')

<div class="page-title">
    <h2>Edit Data Pelayanan</h2>
    <p>Perbarui informasi pelayanan Klinik Bhakti Sehat Persada.</p>
</div>

<div class="edit-container">

    <div class="edit-header">
        <div>
            <h3>Form Edit Pelayanan</h3>
            <p>Ubah informasi pelayanan sesuai kebutuhan klinik.</p>
        </div>
    </div>

    {{-- NOTIFIKASI ERROR --}}
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM EDIT --}}
    <form action="{{ route('admin.pelayanan.update', $pelayanan->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-grid">

            {{-- NAMA PELAYANAN --}}
            <div class="form-group">
                <label>Nama Pelayanan</label>
                <input type="text"
                       name="nama"
                       value="{{ old('nama', $pelayanan->nama) }}"
                       class="form-control"
                       placeholder="Masukkan nama pelayanan"
                       required>
            </div>

            {{-- KATEGORI --}}
            <div class="form-group">
                <label>Kategori</label>
                <input type="text"
                       name="kategori"
                       value="{{ old('kategori', $pelayanan->kategori) }}"
                       class="form-control"
                       placeholder="Masukkan kategori pelayanan"
                       required>
            </div>

            {{-- DESKRIPSI --}}
            <div class="form-group full-width">
                <label>Deskripsi</label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="4"
                          placeholder="Masukkan deskripsi pelayanan"
                          required>{{ old('deskripsi', $pelayanan->deskripsi) }}</textarea>
            </div>

            {{-- HARGA --}}
            <div class="form-group">
                <label>Harga</label>
                <input type="text"
                       name="harga"
                       value="{{ old('harga', $pelayanan->harga) }}"
                       class="form-control"
                       placeholder="Contoh: Rp50.000"
                       required>
            </div>

            {{-- JAM PELAYANAN --}}
            <div class="form-group">
                <label>Jam Pelayanan</label>
                <input type="text"
                       name="jam_pelayanan"
                       value="{{ old('jam_pelayanan', $pelayanan->jam_pelayanan) }}"
                       class="form-control"
                       placeholder="Contoh: 08.00 - 21.00"
                       required>
            </div>

            {{-- GAMBAR SAAT INI --}}
            <div class="form-group full-width">

                <label>Gambar Saat Ini</label>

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

                    $gambar = $daftarFoto[$pelayanan->nama]
                        ?? $pelayanan->gambar;

                    $gambarUrl = null;

                    if ($gambar) {
                        if (filter_var($gambar, FILTER_VALIDATE_URL)) {
                            $gambarUrl = $gambar;
                        } else {
                            $gambar = str_replace('\\', '/', $gambar);
                            $namaFile = basename($gambar);

                            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($gambar)) {
                                $gambarUrl = asset('storage/' . $gambar);
                            } elseif (file_exists(public_path($gambar))) {
                                $gambarUrl = asset(ltrim($gambar, '/'));
                            } elseif (file_exists(public_path('images/' . $namaFile))) {
                                $gambarUrl = asset('images/' . rawurlencode($namaFile));
                            }
                        }
                    }
                @endphp

                @if($gambarUrl)
                    <div class="gambar-preview">
                        <img src="{{ $gambarUrl }}"
                             alt="{{ $pelayanan->nama }}"
                             onerror="this.style.display='none'; document.getElementById('gambar-error').style.display='block';">

                        <p id="gambar-error" style="display:none; color:#dc3545;">
                            Gambar tidak dapat ditampilkan.
                        </p>
                    </div>
                @else
                    <div class="gambar-kosong">
                        Gambar belum tersedia.
                    </div>
                @endif

            </div>

            {{-- UPLOAD GAMBAR --}}
            <div class="form-group full-width">
                <label>Ganti Gambar (Opsional)</label>

                <input type="file"
                       name="gambar"
                       class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">

                <small>
                    Kosongkan jika tidak ingin mengganti gambar.
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>
            </div>

            {{-- STATUS --}}
            <div class="form-group">
                <label>Status Pelayanan</label>

                <select name="status" class="form-select" required>

                    <option value="Aktif"
                        {{ strtolower(old('status', $pelayanan->status)) == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="Nonaktif"
                        {{ strtolower(old('status', $pelayanan->status)) == 'nonaktif' ? 'selected' : '' }}>
                        Nonaktif
                    </option>

                </select>
            </div>

        </div>

        {{-- TOMBOL --}}
        <div class="form-actions">

            <button type="submit" class="btn-simpan">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.pelayanan.index') }}"
               class="btn-kembali">
                Kembali
            </a>

        </div>

    </form>

</div>

<style>

    .page-title {
        margin-bottom: 22px;
    }

    .page-title h2 {
        color: #176b45;
        margin-bottom: 8px;
    }

    .page-title p {
        color: #777;
    }

    .edit-container {
        background: white;
        padding: 25px;
        border-radius: 9px;
        border: 1px solid #e5e5e5;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
    }

    .edit-header {
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }

    .edit-header h3 {
        color: #176b45;
        font-size: 22px;
        margin-bottom: 6px;
    }

    .edit-header p {
        color: #777;
        margin: 0;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group {
        margin-bottom: 5px;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 9px;
    }

    .form-control,
    .form-select {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #d8dfda;
        border-radius: 6px;
        font-size: 14px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #176b45;
        box-shadow: 0 0 0 0.2rem rgba(23,107,69,0.12);
    }

    .gambar-preview {
        margin-top: 8px;
    }

    .gambar-preview img {
        width: 180px;
        height: 130px;
        object-fit: cover;
        border-radius: 7px;
        border: 1px solid #ddd;
        display: block;
    }

    .gambar-kosong {
        padding: 20px;
        background: #f5f8f6;
        color: #888;
        border-radius: 6px;
        width: fit-content;
    }

    .form-group small {
        display: block;
        color: #888;
        margin-top: 7px;
        font-size: 12px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }

    .btn-simpan,
    .btn-kembali {
        padding: 11px 20px;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-simpan {
        background: #176b45;
        color: white;
    }

    .btn-simpan:hover {
        background: #105536;
    }

    .btn-kembali {
        background: #6c757d;
        color: white;
    }

    .btn-kembali:hover {
        background: #565e64;
        color: white;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        padding: 12px 15px;
        border-radius: 5px;
        margin-bottom: 18px;
    }

    .alert-error {
        background: #f8d7da;
        color: #721c24;
        padding: 12px 15px;
        border-radius: 5px;
        margin-bottom: 18px;
    }

    @media(max-width: 700px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .full-width {
            grid-column: auto;
        }

        .edit-container {
            padding: 16px;
        }

        .form-actions {
            flex-wrap: wrap;
        }
    }

</style>

@endsection
