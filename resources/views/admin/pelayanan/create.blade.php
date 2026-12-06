@extends('admin.template')

@section('title', 'Tambah Pelayanan')

@section('content')

<div class="page-title">
    <h2>Tambah Data Pelayanan</h2>
    <p>Tambahkan informasi layanan kesehatan Klinik Bhakti Sehat Persada.</p>
</div>

@if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="form-container">

    <div class="form-header">
        <h3>Form Tambah Pelayanan</h3>
        <p>Silakan lengkapi informasi pelayanan berikut.</p>
    </div>

    <form action="{{ route('admin.pelayanan.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="form-group">
            <label>Nama Pelayanan</label>
            <input type="text"
                   name="nama"
                   value="{{ old('nama') }}"
                   placeholder="Contoh: Pemeriksaan Umum"
                   required>
        </div>

        <div class="form-group">
            <label>Kategori Pelayanan</label>
            <input type="text"
                   name="kategori"
                   value="{{ old('kategori') }}"
                   placeholder="Contoh: Pasien Umum"
                   required>
        </div>

        <div class="form-group">
            <label>Deskripsi Pelayanan</label>
            <textarea name="deskripsi"
                      rows="5"
                      placeholder="Masukkan deskripsi pelayanan..."
                      required>{{ old('deskripsi') }}</textarea>
        </div>

        <div class="form-row">

            <div class="form-group">
                <label>Harga Pelayanan</label>
                <input type="text"
                       name="harga"
                       value="{{ old('harga') }}"
                       placeholder="Contoh: Rp50.000"
                       required>
            </div>

            <div class="form-group">
                <label>Jam Pelayanan</label>
                <input type="text"
                       name="jam_pelayanan"
                       value="{{ old('jam_pelayanan') }}"
                       placeholder="Contoh: Senin - Jumat, 08.00 - 16.00"
                       required>
            </div>

        </div>

        <div class="form-group">
            <label>Gambar Pelayanan</label>
            <input type="file"
                   name="gambar"
                   accept=".jpg,.jpeg,.png,.webp"
                   required>
            <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
        </div>

        <div class="form-group">
            <label>Status Pelayanan</label>
            <select name="status" required>
                <option value="">-- Pilih Status --</option>
                <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>
                    Tidak Aktif
                </option>
            </select>
        </div>

        <div class="form-action">

            <a href="{{ route('admin.pelayanan.index') }}"
               class="btn-kembali">
                Kembali
            </a>

            <button type="submit" class="btn-simpan">
                Simpan Pelayanan
            </button>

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

    .form-container {
        background: white;
        padding: 25px;
        border-radius: 9px;
        border: 1px solid #e5e5e5;
        max-width: 900px;
    }

    .form-header {
        margin-bottom: 25px;
    }

    .form-header h3 {
        color: #176b45;
        margin-bottom: 6px;
    }

    .form-header p {
        color: #777;
        font-size: 14px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #444;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
        font-family: Arial, sans-serif;
    }

    .form-group textarea {
        resize: vertical;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #176b45;
    }

    .form-group small {
        display: block;
        color: #888;
        margin-top: 7px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-action {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
    }

    .btn-kembali,
    .btn-simpan {
        padding: 11px 18px;
        border-radius: 5px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-kembali {
        background: #6c757d;
        color: white;
    }

    .btn-simpan {
        background: #176b45;
        color: white;
    }

    .btn-simpan:hover {
        background: #21865b;
    }

    .alert-error {
        background: #f8d7da;
        color: #721c24;
        padding: 12px 15px;
        border-radius: 5px;
        margin-bottom: 18px;
    }

    @media(max-width: 700px) {
        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .form-action {
            flex-wrap: wrap;
        }
    }

</style>

@endsection
