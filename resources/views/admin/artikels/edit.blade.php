@extends('admin.template')

@section('title', 'Edit Pelayanan')

@section('content')

<div class="page-title">
    <h2>Edit Data Pelayanan</h2>
    <p>Perbarui informasi layanan kesehatan Klinik Bhakti Sehat Persada.</p>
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
        <h3>Form Edit Pelayanan</h3>
        <p>Silakan ubah informasi pelayanan sesuai kebutuhan.</p>
    </div>

    <form action="{{ route('admin.pelayanan.update', $pelayanan->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Pelayanan</label>
            <input type="text"
                   name="nama"
                   value="{{ old('nama', $pelayanan->nama) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Kategori Pelayanan</label>
            <input type="text"
                   name="kategori"
                   value="{{ old('kategori', $pelayanan->kategori) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Deskripsi Pelayanan</label>
            <textarea name="deskripsi"
                      rows="5"
                      required>{{ old('deskripsi', $pelayanan->deskripsi) }}</textarea>
        </div>

        <div class="form-row">

            <div class="form-group">
                <label>Harga Pelayanan</label>
                <input type="text"
                       name="harga"
                       value="{{ old('harga', $pelayanan->harga) }}"
                       required>
            </div>

            <div class="form-group">
                <label>Jam Pelayanan</label>
                <input type="text"
                       name="jam_pelayanan"
                       value="{{ old('jam_pelayanan', $pelayanan->jam_pelayanan) }}"
                       required>
            </div>

        </div>

        <div class="form-group">
            <label>Gambar Pelayanan Saat Ini</label>

            @if($pelayanan->gambar)
                <div class="gambar-preview">
                    <img src="{{ asset('storage/' . $pelayanan->gambar) }}"
                         alt="{{ $pelayanan->nama }}">
                </div>
            @else
                <p>Tidak ada gambar.</p>
            @endif
        </div>

        <div class="form-group">
            <label>Ganti Gambar Pelayanan (Opsional)</label>
            <input type="file"
                   name="gambar"
                   accept=".jpg,.jpeg,.png,.webp">
            <small>Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.</small>
        </div>

        <div class="form-group">
            <label>Status Pelayanan</label>

            <select name="status" required>

                <option value="Aktif"
                    {{ old('status', $pelayanan->status) == 'Aktif' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="Tidak Aktif"
                    {{ old('status', $pelayanan->status) == 'Tidak Aktif' ? 'selected' : '' }}>
                    Tidak Aktif
                </option>

            </select>
        </div>

        <div class="form-action">

            <a href="{{ route('admin.pelayanan.index') }}"
               class="btn-kembali">
                Kembali
            </a>

            <button type="submit" class="btn-update">
                Simpan Perubahan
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

    .gambar-preview {
        margin-top: 10px;
    }

    .gambar-preview img {
        width: 150px;
        height: 110px;
        object-fit: cover;
        border-radius: 7px;
        border: 1px solid #ddd;
    }

    .form-action {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
    }

    .btn-kembali,
    .btn-update {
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

    .btn-update {
        background: #176b45;
        color: white;
    }

    .btn-update:hover {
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
