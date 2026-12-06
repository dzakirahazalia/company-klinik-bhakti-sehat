<?php

namespace App\Http\Controllers;

use App\Models\Pelayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminPelayananController extends Controller
{
    // =============================================
    // MENAMPILKAN DAFTAR PELAYANAN
    // =============================================

    public function index()
    {
        $pelayanans = Pelayanan::latest()->paginate(10);

        return view('admin.pelayanan.index', compact('pelayanans'));
    }


    // =============================================
    // FORM TAMBAH PELAYANAN
    // =============================================

    public function create()
    {
        return view('admin.pelayanan.create');
    }


    // =============================================
    // MENYIMPAN DATA PELAYANAN
    // =============================================

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|string|max:255',
            'jam_pelayanan' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|string|max:255',
        ]);

        $data = $request->only([
            'nama',
            'kategori',
            'deskripsi',
            'harga',
            'jam_pelayanan',
            'status'
        ]);

        $data['gambar'] = $request->file('gambar')
            ->store('pelayanan', 'public');

        Pelayanan::create($data);

        return redirect()
            ->route('admin.pelayanan.index')
            ->with('success', 'Data pelayanan berhasil ditambahkan.');
    }


    // =============================================
    // FORM EDIT PELAYANAN
    // =============================================

    public function edit($id)
    {
        $pelayanan = Pelayanan::findOrFail($id);

        return view('admin.pelayanan.edit', compact('pelayanan'));
    }


    // =============================================
    // MEMPERBARUI DATA PELAYANAN
    // =============================================

    public function update(Request $request, $id)
    {
        $pelayanan = Pelayanan::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|string|max:255',
            'jam_pelayanan' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|string|max:255',
        ]);

        $data = $request->only([
            'nama',
            'kategori',
            'deskripsi',
            'harga',
            'jam_pelayanan',
            'status'
        ]);

        if ($request->hasFile('gambar')) {

            if ($pelayanan->gambar) {
                Storage::disk('public')->delete($pelayanan->gambar);
            }

            $data['gambar'] = $request->file('gambar')
                ->store('pelayanan', 'public');
        }

        $pelayanan->update($data);

        return redirect()
            ->route('admin.pelayanan.index')
            ->with('success', 'Data pelayanan berhasil diperbarui.');
    }


    // =============================================
    // MENGHAPUS DATA PELAYANAN
    // =============================================

    public function destroy($id)
    {
        $pelayanan = Pelayanan::findOrFail($id);

        if ($pelayanan->gambar) {
            Storage::disk('public')->delete($pelayanan->gambar);
        }

        $pelayanan->delete();

        return redirect()
            ->route('admin.pelayanan.index')
            ->with('success', 'Data pelayanan berhasil dihapus.');
    }


    // =============================================
    // MENGAMBIL GAMBAR UNTUK PDF
    // =============================================

    private function gambarUntukPdf($gambar, $namaPelayanan)
    {
        $path = null;

        // 1. Mencari gambar berdasarkan data database
        if (!empty($gambar)) {

            $namaFile = basename($gambar);

            $lokasiGambar = [
                public_path('images/' . $namaFile),
                public_path($gambar),
            ];

            foreach ($lokasiGambar as $lokasi) {

                if (is_file($lokasi)) {
                    $path = $lokasi;
                    break;
                }
            }

            // Mencari gambar di storage/public
            if (!$path && Storage::disk('public')->exists($gambar)) {
                $path = Storage::disk('public')->path($gambar);
            }
        }


        // 2. Pemetaan gambar berdasarkan nama pelayanan
        $daftarGambar = [

            'pemeriksaan umum' =>
                'PEMERIKSAAN UMUM.jpg',

            'konsultasi dokter umum' =>
                'KONSULTASI DOKTER UMUM.jpg',

            'pemeriksaan tekanan darah' =>
                'TEKANAN DARAH.jpg',

            'pemeriksaan kesehatan dasar' =>
                'PEMERIKSAAN KESEHATAN DASAR.jpg',

            'pemeriksaan gula darah' =>
                'PEMERIKSAAN GULA DARAH.jpg',

            'pemeriksaan kolesterol' =>
                'PEMERIKSAAN KOLESTROL.jpg',

            'pemeriksaan kolestrol' =>
                'PEMERIKSAAN KOLESTROL.jpg',

            'pemeriksaan asam urat' =>
                'PEMERIKSAAN ASAM URAT.jpg',

            'pemeriksaan gigi' =>
                'PEMERIKSAAN GIGI.jpg',

            'konsultasi gigi' =>
                'konsultasi gigi.jpg',

            'perawatan gigi' =>
                'PERAWATAN GIGI.jpg',
        ];


        // 3. Jika gambar database tidak ditemukan,
        // cari berdasarkan nama pelayanan
        if (!$path) {

            $nama = mb_strtolower(trim($namaPelayanan));

            if (isset($daftarGambar[$nama])) {

                $lokasi = public_path(
                    'images/' . $daftarGambar[$nama]
                );

                if (is_file($lokasi)) {
                    $path = $lokasi;
                }
            }
        }


        // 4. Jika gambar tidak ditemukan
        if (!$path || !is_file($path)) {
            return null;
        }


        // 5. Memeriksa format gambar
        $mime = mime_content_type($path);

        if (!in_array($mime, [
            'image/jpeg',
            'image/png',
            'image/webp'
        ])) {
            return null;
        }


        // 6. Mengubah gambar menjadi Base64
        $gambarBase64 = base64_encode(
            file_get_contents($path)
        );

        return 'data:' . $mime . ';base64,' . $gambarBase64;
    }


    // =============================================
    // CETAK DAN TAMPILKAN LAPORAN PDF
    // =============================================

    public function cetakPdf()
    {
        // Mengambil seluruh data pelayanan
        $pelayanans = Pelayanan::orderBy('id', 'asc')->get();

        $rows = '';

        foreach ($pelayanans as $index => $pelayanan) {

            // Mengamankan teks HTML
            $escape = function ($value) {

                return htmlspecialchars(
                    (string) ($value ?? '-'),
                    ENT_QUOTES,
                    'UTF-8'
                );
            };


            // Mengambil gambar pelayanan
            $gambar = $this->gambarUntukPdf(
                $pelayanan->gambar,
                $pelayanan->nama
            );


            // Menampilkan gambar
            if ($gambar) {

                $gambarHtml = '
                    <img src="' . $gambar . '"
                         width="75"
                         height="55">
                ';

            } else {

                $gambarHtml = '-';
            }


            // Membuat baris tabel
            $rows .= '
                <tr>

                    <td>' . ($index + 1) . '</td>

                    <td class="gambar">
                        ' . $gambarHtml . '
                    </td>

                    <td class="nama">
                        ' . $escape($pelayanan->nama) . '
                    </td>

                    <td>
                        ' . $escape($pelayanan->kategori) . '
                    </td>

                    <td class="deskripsi">
                        ' . $escape($pelayanan->deskripsi) . '
                    </td>

                    <td>
                        ' . $escape($pelayanan->harga) . '
                    </td>

                    <td>
                        ' . $escape($pelayanan->jam_pelayanan) . '
                    </td>

                    <td>
                        ' . $escape($pelayanan->status) . '
                    </td>

                </tr>
            ';
        }


        // Jika belum ada data pelayanan
        if ($pelayanans->isEmpty()) {

            $rows = '
                <tr>
                    <td colspan="8">
                        Belum ada data pelayanan.
                    </td>
                </tr>
            ';
        }


        // =============================================
        // DESAIN LAPORAN PDF
        // =============================================

        $html = '

        <!DOCTYPE html>
        <html>

        <head>

            <meta charset="UTF-8">

            <style>

                @page {
                    size: A4 landscape;
                    margin: 25px;
                }

                body {
                    font-family: Arial, sans-serif;
                    font-size: 10px;
                    color: #333333;
                }

                .header {
                    text-align: center;
                    border-bottom: 3px solid #176b45;
                    padding-bottom: 12px;
                    margin-bottom: 20px;
                }

                .header h2 {
                    color: #176b45;
                    font-size: 20px;
                    margin-bottom: 5px;
                }

                .header p {
                    margin: 4px;
                }

                .info {
                    margin-bottom: 15px;
                    line-height: 1.8;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                }

                th {
                    background-color: #176b45;
                    color: white;
                    padding: 9px 5px;
                    border: 1px solid #176b45;
                    text-align: center;
                }

                td {
                    padding: 7px 5px;
                    border: 1px solid #cccccc;
                    text-align: center;
                    vertical-align: middle;
                }

                .gambar {
                    text-align: center;
                }

                .nama {
                    text-align: left;
                    font-weight: bold;
                }

                .deskripsi {
                    text-align: left;
                }

                .total {
                    margin-top: 15px;
                    color: #176b45;
                    font-weight: bold;
                }

                .footer {
                    margin-top: 35px;
                    text-align: right;
                    line-height: 1.5;
                }

            </style>

        </head>


        <body>

            <div class="header">

                <h2>KLINIK BHAKTI SEHAT PERSADA</h2>

                <p>
                    <strong>
                        LAPORAN DATA PELAYANAN KESEHATAN
                    </strong>
                </p>

                <p>Informasi Pelayanan Klinik</p>

            </div>


            <div class="info">

                <strong>Tanggal Cetak:</strong>
                ' . date('d-m-Y') . '

                <br>

                <strong>Jumlah Pelayanan:</strong>
                ' . $pelayanans->count() . ' layanan

            </div>


            <table>

                <thead>

                    <tr>

                        <th width="5%">No</th>

                        <th width="10%">Gambar</th>

                        <th width="16%">Nama Pelayanan</th>

                        <th width="11%">Kategori</th>

                        <th width="23%">Deskripsi</th>

                        <th width="10%">Harga</th>

                        <th width="14%">Jam Pelayanan</th>

                        <th width="11%">Status</th>

                    </tr>

                </thead>


                <tbody>

                    ' . $rows . '

                </tbody>

            </table>


            <div class="total">

                Total Seluruh Pelayanan:
                ' . $pelayanans->count() . ' layanan

            </div>


            <div class="footer">

                <strong>Klinik Bhakti Sehat Persada</strong>

                <br>

                Dokumen dicetak melalui sistem administrasi klinik.

            </div>


        </body>

        </html>

        ';


        // Membuat PDF
        $pdf = Pdf::loadHTML($html);

        // Mengatur ukuran kertas
        $pdf->setPaper('A4', 'landscape');

        // Menampilkan PDF langsung di browser
        return $pdf->stream(
            'Laporan-Data-Pelayanan-Klinik.pdf'
        );
    }

}
