<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileKlinik extends Model
{
    protected $table = 'profile_kliniks';

    protected $fillable = [
        'judul_profil',
        'deskripsi_profil',
        'judul_tentang',
        'deskripsi_tentang',
        'judul_visi',
        'isi_visi',
        'judul_misi',
        'isi_misi',
        'judul_layanan',
        'judul_umum',
        'deskripsi_umum',
        'judul_laboratorium',
        'deskripsi_laboratorium',
        'judul_gigi',
        'deskripsi_gigi',
    ];

    public static function defaultAttributes(): array
    {
        return [
            'judul_profil' => 'Profil Klinik',
            'deskripsi_profil' => 'Mengenal lebih dekat Klinik Bhakti Sehat Persada',
            'judul_tentang' => 'Tentang Klinik Kami',
            'deskripsi_tentang' => 'Mengenal layanan dan komitmen kami dalam memberikan informasi kesehatan.',
            'judul_visi' => 'Visi',
            'isi_visi' => 'Menjadi penyedia informasi pelayanan kesehatan yang mudah diakses, informatif, dan membantu masyarakat mengenal berbagai layanan kesehatan yang tersedia.',
            'judul_misi' => 'Misi',
            'isi_misi' => 'Menyediakan informasi pelayanan kesehatan secara jelas, menyajikan informasi harga dan jam pelayanan, serta memudahkan pengunjung menemukan layanan yang sesuai dengan kebutuhannya.',
            'judul_layanan' => 'Layanan Kami',
            'judul_umum' => 'Pasien Umum',
            'deskripsi_umum' => 'Informasi pemeriksaan kesehatan umum dan konsultasi untuk membantu mengetahui kondisi kesehatan.',
            'judul_laboratorium' => 'Laboratorium',
            'deskripsi_laboratorium' => 'Informasi layanan pemeriksaan laboratorium untuk mendukung pemeriksaan kesehatan.',
            'judul_gigi' => 'Poli Gigi',
            'deskripsi_gigi' => 'Informasi pemeriksaan dan perawatan kesehatan gigi serta mulut.',
        ];
    }
}
