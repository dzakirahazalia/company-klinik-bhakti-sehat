@extends('admin.template')

@section('title', 'Profil Klinik')

@section('content')

<div class="page-title">
    <h2>Profil Klinik</h2>
    <p>Kelola informasi Klinik Bhakti Sehat Persada.</p>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form action="{{ route('admin.profil.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div class="data-container">

        <h3>Informasi Profil Klinik</h3>
        <p class="subtitle">Perbarui informasi yang ditampilkan pada website.</p>

        <div class="form-group">
            <label>Deskripsi Klinik</label>
            <textarea name="deskripsi_profil" required>{{ old('deskripsi_profil', $profil->deskripsi_profil) }}</textarea>
        </div>

        <div class="form-group">
            <label>Tentang Klinik</label>
            <textarea name="deskripsi_tentang" required>{{ old('deskripsi_tentang', $profil->deskripsi_tentang) }}</textarea>
        </div>

        <div class="form-group">
            <label>Visi Klinik</label>
            <textarea name="isi_visi" required>{{ old('isi_visi', $profil->isi_visi) }}</textarea>
        </div>

        <div class="form-group">
            <label>Misi Klinik</label>
            <textarea name="isi_misi" required>{{ old('isi_misi', $profil->isi_misi) }}</textarea>
        </div>

        <hr>

        <h3>Informasi Layanan Klinik</h3>
        <p class="subtitle">Perbarui deskripsi setiap kategori layanan.</p>

        <div class="form-group">
            <label>Pasien Umum</label>
            <textarea name="deskripsi_umum" required>{{ old('deskripsi_umum', $profil->deskripsi_umum) }}</textarea>
        </div>

        <div class="form-group">
            <label>Laboratorium</label>
            <textarea name="deskripsi_laboratorium" required>{{ old('deskripsi_laboratorium', $profil->deskripsi_laboratorium) }}</textarea>
        </div>

        <div class="form-group">
            <label>Poli Gigi</label>
            <textarea name="deskripsi_gigi" required>{{ old('deskripsi_gigi', $profil->deskripsi_gigi) }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-simpan">
                Simpan Perubahan
            </button>

            <a href="{{ route('profile') }}" target="_blank" class="btn-lihat">
                Lihat Website
            </a>
        </div>

    </div>
</form>

<style>
.page-title {
    margin-bottom: 22px;
}

.page-title h2 {
    color: #176b45;
    margin-bottom: 8px;
}

.page-title p,
.subtitle {
    color: #777;
    font-size: 14px;
}

.data-container {
    background: white;
    padding: 25px;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
}

.data-container h3 {
    color: #176b45;
    margin-bottom: 7px;
}

.subtitle {
    margin-bottom: 22px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #344a3a;
}

.form-group textarea {
    width: 100%;
    min-height: 95px;
    padding: 12px;
    border: 1px solid #ced4da;
    border-radius: 5px;
    font-family: Arial, sans-serif;
    font-size: 14px;
    resize: vertical;
}

.form-group textarea:focus {
    outline: none;
    border-color: #198754;
}

.data-container hr {
    border: 0;
    border-top: 1px solid #e5e5e5;
    margin: 28px 0;
}

.form-actions {
    display: flex;
    gap: 12px;
    margin-top: 25px;
    flex-wrap: wrap;
}

.btn-simpan,
.btn-lihat {
    padding: 12px 20px;
    border-radius: 5px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    text-decoration: none;
}

.btn-simpan {
    background: #176b45;
    color: white;
    border: none;
}

.btn-lihat {
    background: #e8f5ec;
    color: #176b45;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    padding: 12px;
    border-radius: 5px;
    margin-bottom: 18px;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    padding: 12px;
    border-radius: 5px;
    margin-bottom: 18px;
}

@media(max-width: 700px) {
    .data-container {
        padding: 17px;
    }

    .form-actions {
        flex-direction: column;
    }

    .form-actions button,
    .form-actions a {
        text-align: center;
    }
}
</style>

@endsection
