@extends('admin.template')

@section('title', 'Data Pelayanan')

@section('content')

<div class="page-title">
    <h2>Data Pelayanan</h2>
    <p>Kelola seluruh informasi pelayanan Klinik Bhakti Sehat Persada.</p>
</div>

{{-- NOTIFIKASI --}}
@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert-error">
        {{ session('error') }}
    </div>
@endif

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
            <h3>Daftar Data Pelayanan</h3>
            <p>Informasi layanan kesehatan yang tersedia di klinik.</p>
        </div>

        <div class="header-actions">

            <a href="{{ route('admin.pelayanan.pdf') }}"
               class="btn-pdf">
                Cetak / Unduh PDF
            </a>

            <a href="{{ route('admin.pelayanan.create') }}"
               class="btn-tambah">
                + Tambah Pelayanan
            </a>

        </div>
    </div>

    {{-- TABEL --}}
    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Pelayanan</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Jam Pelayanan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pelayanans as $pelayanan)

                    @php
                        // Daftar gambar yang tersedia di public/images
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

                        // Mengambil gambar berdasarkan nama pelayanan.
                        // Jika tidak ada di daftar, gunakan gambar dari database.
                        $gambar = $daftarFoto[$pelayanan->nama]
                            ?? $pelayanan->gambar;

                        $urlGambar = null;

                        if ($gambar) {

                            // Jika gambar berupa URL
                            if (filter_var($gambar, FILTER_VALIDATE_URL)) {

                                $urlGambar = $gambar;

                            } else {

                                $gambar = str_replace('\\', '/', $gambar);
                                $namaFile = basename($gambar);

                                // Jika gambar tersimpan di storage/app/public
                                if (\Illuminate\Support\Facades\Storage::disk('public')->exists($gambar)) {

                                    $urlGambar = asset('storage/' . $gambar);

                                }

                                // Jika gambar tersimpan langsung di folder public
                                elseif (file_exists(public_path($gambar))) {

                                    $urlGambar = asset(ltrim($gambar, '/'));

                                }

                                // Jika gambar berada di public/images
                                elseif (file_exists(public_path('images/' . $namaFile))) {

                                    $urlGambar = asset('images/' . rawurlencode($namaFile));

                                }
                            }
                        }
                    @endphp

                    <tr>

                        {{-- NOMOR --}}
                        <td>
                            {{ $pelayanans->firstItem() + $loop->index }}
                        </td>

                        {{-- GAMBAR --}}
                        <td>
                            @if($urlGambar)

                                <img
                                    src="{{ $urlGambar }}"
                                    alt="{{ $pelayanan->nama }}"
                                    class="gambar-pelayanan"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                                >

                                <span class="gambar-error" style="display:none;">
                                    Gambar tidak ditemukan
                                </span>

                            @else

                                <span class="text-muted">
                                    Tidak ada gambar
                                </span>

                            @endif
                        </td>

                        {{-- NAMA --}}
                        <td>
                            <strong>{{ $pelayanan->nama }}</strong>
                        </td>

                        {{-- KATEGORI --}}
                        <td>{{ $pelayanan->kategori }}</td>

                        {{-- HARGA --}}
                        <td>{{ $pelayanan->harga }}</td>

                        {{-- JAM --}}
                        <td>{{ $pelayanan->jam_pelayanan }}</td>

                        {{-- STATUS --}}
                        <td>
                            @if(strtolower($pelayanan->status) == 'aktif')
                                <span class="status aktif">Aktif</span>
                            @else
                                <span class="status nonaktif">
                                    {{ $pelayanan->status }}
                                </span>
                            @endif
                        </td>

                        {{-- AKSI --}}
                        <td>
                            <div class="aksi">

                                {{-- EDIT --}}
                                <a href="{{ route('admin.pelayanan.edit', $pelayanan->id) }}"
                                   class="btn-edit">
                                    Edit
                                </a>

                                {{-- HAPUS --}}
                                <form
                                    action="{{ route('admin.pelayanan.destroy', $pelayanan->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelayanan ini?')">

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
                        <td colspan="8" class="kosong">
                            Belum ada data pelayanan.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

    {{-- INFORMASI JUMLAH DATA --}}
    @if($pelayanans->total() > 0)

        <div class="pagination-info">
            Menampilkan {{ $pelayanans->firstItem() }}
            sampai {{ $pelayanans->lastItem() }}
            dari {{ $pelayanans->total() }} data pelayanan.
        </div>

        {{-- PAGINATION --}}
        @if($pelayanans->hasPages())

            <div class="pagination-container">

                {{-- SEBELUMNYA --}}
                @if($pelayanans->onFirstPage())
                    <span class="page-link disabled">&laquo;</span>
                @else
                    <a href="{{ $pelayanans->previousPageUrl() }}"
                       class="page-link">&laquo;</a>
                @endif

                {{-- NOMOR HALAMAN --}}
                @foreach($pelayanans->getUrlRange(1, $pelayanans->lastPage()) as $page => $url)

                    @if($page == $pelayanans->currentPage())
                        <span class="page-link active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="page-link">
                            {{ $page }}
                        </a>
                    @endif

                @endforeach

                {{-- SELANJUTNYA --}}
                @if($pelayanans->hasMorePages())
                    <a href="{{ $pelayanans->nextPageUrl() }}"
                       class="page-link">&raquo;</a>
                @else
                    <span class="page-link disabled">&raquo;</span>
                @endif

            </div>

        @endif

    @endif

</div>

{{-- CSS --}}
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

    .data-container {
        background: white;
        padding: 22px;
        border-radius: 9px;
        border: 1px solid #e5e5e5;
    }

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

    .header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-pdf {
        background: #dc3545;
        color: white;
        padding: 11px 17px;
        text-decoration: none;
        border-radius: 5px;
        white-space: nowrap;
        font-size: 14px;
        font-weight: 600;
    }

    .btn-pdf:hover {
        background: #bb2d3b;
        color: white;
    }

    .btn-tambah {
        background: #176b45;
        color: white;
        padding: 11px 17px;
        text-decoration: none;
        border-radius: 5px;
        white-space: nowrap;
    }

    .btn-tambah:hover {
        background: #21865b;
        color: white;
    }

    .table-container {
        width: 100%;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1000px;
    }

    thead {
        background: #176b45;
        color: white;
    }

    th, td {
        padding: 13px 12px;
        text-align: left;
        border-bottom: 1px solid #e5e5e5;
        vertical-align: middle;
    }

    tbody tr:hover {
        background: #f5faf7;
    }

    .gambar-pelayanan {
        width: 85px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        display: block;
    }

    .gambar-error, .text-muted {
        color: #888;
        font-size: 12px;
    }

    .status {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .aktif {
        background: #d4edda;
        color: #176b45;
    }

    .nonaktif {
        background: #f8d7da;
        color: #721c24;
    }

    .aksi {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .aksi form {
        margin: 0;
    }

    .btn-edit, .btn-hapus {
        display: inline-block;
        padding: 8px 11px;
        border-radius: 5px;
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
        color: white;
    }

    .btn-hapus {
        background: #dc3545;
    }

    .btn-hapus:hover {
        background: #bb2d3b;
    }

    .kosong {
        text-align: center;
        padding: 30px;
        color: #777;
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

    .pagination-info {
        text-align: center;
        color: #777;
        font-size: 14px;
        margin-top: 22px;
        padding-bottom: 18px;
        border-bottom: 1px solid #eee;
    }

    .pagination-container {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 20px;
        flex-wrap: wrap;
    }

    .page-link {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        min-width: 44px;
        height: 44px;
        padding: 8px 13px;
        border: 1px solid #ddd;
        border-radius: 7px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        color: #176b45;
        background: white;
    }

    .page-link:hover {
        background: #e8f5ed;
    }

    .page-link.active {
        background: #176b45;
        color: white;
        border-color: #176b45;
    }

    .page-link.disabled {
        color: #aaa;
        background: #f1f1f1;
        cursor: not-allowed;
    }

    @media(max-width: 700px) {

        .data-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .header-actions {
            width: 100%;
        }

        .header-actions a {
            text-align: center;
        }

        .data-container {
            padding: 15px;
        }
    }

</style>

@endsection
