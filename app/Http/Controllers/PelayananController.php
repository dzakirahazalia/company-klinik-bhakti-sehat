<?php

namespace App\Http\Controllers;

use App\Models\Pelayanan;

class PelayananController extends Controller
{
    // =============================================
    // MENAMPILKAN DAFTAR PELAYANAN PUBLIK
    // =============================================

    public function index()
{
    $pelayanans = Pelayanan::latest()->paginate(6);

    return view('pelayanan.index', compact('pelayanans'));
}


    // =============================================
    // MENAMPILKAN DETAIL PELAYANAN
    // =============================================

    public function show($id)
    {
        // Mengambil data pelayanan berdasarkan ID
        $pelayanan = Pelayanan::findOrFail($id);

        return view('pelayanan.detail', compact('pelayanan'));
    }
}