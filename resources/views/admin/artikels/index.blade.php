@extends('admin.template')

@section('title', 'Kelola Artikel / Berita')

@section('content')

<div class="page-title">
    <h2>Kelola Artikel / Berita</h2>
    <p>Kelola informasi artikel dan berita Klinik Bhakti Sehat Persada.</p>
</div>

{{-- NOTIFIKASI BERHASIL --}}
@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- NOTIFIKASI ERROR --}}
@if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="data-container">

    {{-- HEADER --}}
    <div class="data-header">

        <div>
            <h3>Daftar Artikel / Berita</h3>
            <p>Data artikel dan berita klinik.</p>
        </div>

        <a href="{{ route('admin.artikels.create') }}"
           class="btn-tambah">
            + Tambah Artikel
        </a>

    </div>

    {{-- TABEL ARTIKEL --}}
    <div class="table-container">

        <table>

            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Judul Artikel</th>
                    <th width="130">Gambar</th>
                    <th>Isi Artikel</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($artikels as $artikel)

                    <tr>

                        {{-- NOMOR URUT --}}
                        <td>
                            {{ $artikels->firstItem() + $loop->index }}
                        </td>

                        {{-- JUDUL --}}
                        <td>
                            {{ $artikel->judul }}
                        </td>

                        {{-- GAMBAR --}}
                        <td>
                            @if($artikel->gambar)

                                <img
                                    src="{{ asset('storage/' . $artikel->gambar) }}"
                                    alt="Gambar Artikel"
                                    class="gambar-artikel"
                                >

                            @else

                                <span class="text-muted">
                                    Tidak ada gambar
                                </span>

                            @endif
                        </td>

                        {{-- ISI ARTIKEL --}}
                        <td>
                            {{ \Illuminate\Support\Str::limit($artikel->isi, 60) }}
                        </td>

                        {{-- TOMBOL AKSI --}}
                        <td>

                            <div class="aksi">

                                <a href="{{ route('admin.artikels.edit', $artikel->id) }}"
                                   class="btn-edit">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.artikels.destroy', $artikel->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-hapus">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="kosong">
                            Belum ada data artikel.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- INFORMASI JUMLAH ARTIKEL --}}
    @if($artikels->total() > 0)

        <div class="pagination-info">

            Menampilkan
            <strong>{{ $artikels->firstItem() }}</strong>
            sampai
            <strong>{{ $artikels->lastItem() }}</strong>
            dari
            <strong>{{ $artikels->total() }}</strong>
            artikel.

        </div>

    @endif

    {{-- NAVIGASI HALAMAN --}}
    @if($artikels->hasPages())

        <div class="pagination-container">

            {{-- TOMBOL SEBELUMNYA --}}
            @if($artikels->onFirstPage())

                <span class="page-btn disabled">
                    &laquo;
                </span>

            @else

                <a href="{{ $artikels->previousPageUrl() }}"
                   class="page-btn">
                    &laquo;
                </a>

            @endif

            {{-- NOMOR HALAMAN --}}
            @for($i = 1; $i <= $artikels->lastPage(); $i++)

                @if($i == $artikels->currentPage())

                    <span class="page-btn active">
                        {{ $i }}
                    </span>

                @else

                    <a href="{{ $artikels->url($i) }}"
                       class="page-btn">
                        {{ $i }}
                    </a>

                @endif

            @endfor

            {{-- TOMBOL SELANJUTNYA --}}
            @if($artikels->hasMorePages())

                <a href="{{ $artikels->nextPageUrl() }}"
                   class="page-btn">
                    &raquo;
                </a>

            @else

                <span class="page-btn disabled">
                    &raquo;
                </span>

            @endif

        </div>

    @endif

</div>


{{-- CSS --}}
<style>

    /* JUDUL HALAMAN */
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


    /* CONTAINER UTAMA */
    .data-container {
        background: white;
        padding: 22px;
        border-radius: 8px;
        border: 1px solid #e5e5e5;
    }


    /* HEADER DATA */
    .data-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
        gap: 15px;
    }

    .data-header h3 {
        color: #176b45;
        margin-bottom: 6px;
    }

    .data-header p {
        color: #777;
        font-size: 14px;
    }


    /* TOMBOL TAMBAH */
    .btn-tambah {
        background: #176b45;
        color: white;
        padding: 11px 17px;
        text-decoration: none;
        border-radius: 5px;
        white-space: nowrap;
        transition: 0.3s;
    }

    .btn-tambah:hover {
        background: #21865b;
    }


    /* TABEL */
    .table-container {
        width: 100%;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    thead {
        background: #176b45;
        color: white;
    }

    th, td {
        padding: 13px 12px;
        text-align: left;
        border-bottom: 1px solid #e5e5e5;
    }

    tbody tr:hover {
        background: #f8faf9;
    }


    /* GAMBAR ARTIKEL */
    .gambar-artikel {
        width: 75px;
        height: 55px;
        object-fit: cover;
        border-radius: 5px;
    }

    .text-muted {
        color: #888;
        font-size: 13px;
    }


    /* TOMBOL AKSI */
    .aksi {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .aksi form {
        margin: 0;
    }

    .btn-edit,
    .btn-hapus {
        padding: 7px 11px;
        border-radius: 4px;
        color: white;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 13px;
    }

    .btn-edit {
        background: #e0a800;
    }

    .btn-edit:hover {
        background: #c69500;
    }

    .btn-hapus {
        background: #dc3545;
    }

    .btn-hapus:hover {
        background: #bd2130;
    }


    /* DATA KOSONG */
    .kosong {
        text-align: center;
        padding: 30px;
        color: #777;
    }


    /* NOTIFIKASI */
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


    /* INFORMASI PAGINATION */
    .pagination-info {
        color: #777;
        font-size: 13px;
        margin-top: 20px;
        text-align: center;
    }


    /* NAVIGASI HALAMAN */
    .pagination-container {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 15px;
        padding-top: 18px;
        border-top: 1px solid #eee;
    }

    .page-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        min-width: 38px;
        height: 38px;
        padding: 0 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        color: #176b45;
        background: white;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
        transition: 0.3s;
    }

    .page-btn:hover {
        background: #e6f3ec;
        border-color: #176b45;
    }

    .page-btn.active {
        background: #176b45;
        color: white;
        border-color: #176b45;
    }

    .page-btn.disabled {
        color: #aaa;
        background: #f1f1f1;
        border-color: #ddd;
        cursor: not-allowed;
    }


    /* RESPONSIVE */
    @media(max-width: 700px) {

        .data-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .data-container {
            padding: 15px;
        }

    }

</style>

@endsection
