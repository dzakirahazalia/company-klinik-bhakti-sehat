@extends('admin.template')

@section('title', 'Tambah Artikel')

@section('content')

<div class="page-title">
    <h2>Tambah Artikel</h2>
    <p>Masukkan informasi artikel atau berita klinik.</p>
</div>

<div style="background:white; padding:25px; border-radius:8px;">

    <form action="{{ route('admin.artikels.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div style="margin-bottom:15px;">
            <label>Judul Artikel</label>
            <input type="text" name="judul"
                   value="{{ old('judul') }}"
                   class="form-control"
                   style="width:100%; padding:10px;"
                   required>

            @error('judul')
                <small style="color:red;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom:15px;">
            <label>Gambar Artikel</label>
            <input type="file" name="gambar"
                   accept="image/*"
                   style="display:block; margin-top:8px;">

            @error('gambar')
                <small style="color:red;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom:20px;">
            <label>Isi Artikel</label>
            <textarea name="isi" rows="8"
                      style="width:100%; padding:10px;"
                      required>{{ old('isi') }}</textarea>

            @error('isi')
                <small style="color:red;">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit"
                style="background:#176b49; color:white; padding:10px 20px; border:0; border-radius:5px;">
            Simpan Artikel
        </button>

        <a href="{{ route('admin.artikels.index') }}"
           style="margin-left:10px; color:#555;">
            Kembali
        </a>

    </form>

</div>

@endsection
