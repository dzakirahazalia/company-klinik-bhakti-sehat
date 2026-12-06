<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelayanan;

class PelayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Pelayanan::create([
            'nama' => 'Pemeriksaan Umum',
            'kategori' => 'Pasien Umum',
            'deskripsi' => 'Pelayanan pemeriksaan kesehatan umum bagi pasien.',
            'harga' => 'Rp50.000',
            'jam_pelayanan' => '08.00 - 21.00',
            'gambar' => 'pemeriksaan-umum.jpg',
            'status' => 'Aktif',
        ]);

        Pelayanan::create([
            'nama' => 'Konsultasi Dokter Umum',
            'kategori' => 'Pasien Umum',
            'deskripsi' => 'Konsultasi mengenai kondisi dan keluhan kesehatan pasien.',
            'harga' => 'Rp50.000',
            'jam_pelayanan' => '08.00 - 21.00',
            'gambar' => 'konsultasi-umum.jpg',
            'status' => 'Aktif',
        ]);

        Pelayanan::create([
            'nama' => 'Pemeriksaan Tekanan Darah',
            'kategori' => 'Pasien Umum',
            'deskripsi' => 'Pemeriksaan tekanan darah untuk mengetahui kondisi pasien.',
            'harga' => 'Rp20.000',
            'jam_pelayanan' => '08.00 - 21.00',
            'gambar' => 'tekanan-darah.jpg',
            'status' => 'Aktif',
        ]);

        Pelayanan::create([
            'nama' => 'Pemeriksaan Kesehatan Dasar',
            'kategori' => 'Pasien Umum',
            'deskripsi' => 'Pemeriksaan dasar untuk mengetahui kondisi kesehatan pasien.',
            'harga' => 'Rp40.000',
            'jam_pelayanan' => '08.00 - 21.00',
            'gambar' => 'kesehatan-dasar.jpg',
            'status' => 'Aktif',
        ]);


        Pelayanan::create([
            'nama' => 'Pemeriksaan Gula Darah',
            'kategori' => 'Laboratorium',
            'deskripsi' => 'Pemeriksaan kadar gula darah melalui layanan laboratorium.',
            'harga' => 'Rp25.000',
            'jam_pelayanan' => '08.00 - 21.00',
            'gambar' => 'gula-darah.jpg',
            'status' => 'Aktif',
        ]);

        Pelayanan::create([
            'nama' => 'Pemeriksaan Kolesterol',
            'kategori' => 'Laboratorium',
            'deskripsi' => 'Pemeriksaan kadar kolesterol dalam darah.',
            'harga' => 'Rp35.000',
            'jam_pelayanan' => '08.00 - 21.00',
            'gambar' => 'kolesterol.jpg',
            'status' => 'Aktif',
        ]);

        Pelayanan::create([
            'nama' => 'Pemeriksaan Asam Urat',
            'kategori' => 'Laboratorium',
            'deskripsi' => 'Pemeriksaan kadar asam urat dalam darah.',
            'harga' => 'Rp30.000',
            'jam_pelayanan' => '08.00 - 21.00',
            'gambar' => 'asam-urat.jpg',
            'status' => 'Aktif',
        ]);


        Pelayanan::create([
            'nama' => 'Pemeriksaan Gigi',
            'kategori' => 'Poli Gigi',
            'deskripsi' => 'Pemeriksaan kondisi kesehatan gigi dan mulut pasien.',
            'harga' => 'Rp50.000',
            'jam_pelayanan' => '08.00 - 12.00',
            'gambar' => 'pemeriksaan-gigi.jpg',
            'status' => 'Aktif',
        ]);

        Pelayanan::create([
            'nama' => 'Konsultasi Gigi',
            'kategori' => 'Poli Gigi',
            'deskripsi' => 'Konsultasi mengenai keluhan dan perawatan kesehatan gigi.',
            'harga' => 'Rp50.000',
            'jam_pelayanan' => '08.00 - 12.00',
            'gambar' => 'konsultasi-gigi.jpg',
            'status' => 'Aktif',
        ]);

        Pelayanan::create([
            'nama' => 'Perawatan Gigi',
            'kategori' => 'Poli Gigi',
            'deskripsi' => 'Pelayanan perawatan gigi sesuai kebutuhan pasien.',
            'harga' => 'Rp75.000',
            'jam_pelayanan' => '08.00 - 12.00',
            'gambar' => 'perawatan-gigi.jpg',
            'status' => 'Aktif',
        ]);
    }
}