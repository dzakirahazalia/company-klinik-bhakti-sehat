<?php

namespace App\Http\Controllers;

use App\Models\ProfileKlinik;
use Illuminate\Http\Request;

class AdminProfileController extends Controller
{
    public function edit()
    {
        $profil = ProfileKlinik::firstOrCreate(
            [],
            ProfileKlinik::defaultAttributes()
        );

        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'deskripsi_profil' => 'required|string',
            'deskripsi_tentang' => 'required|string',
            'isi_visi' => 'required|string',
            'isi_misi' => 'required|string',
            'deskripsi_umum' => 'required|string',
            'deskripsi_laboratorium' => 'required|string',
            'deskripsi_gigi' => 'required|string',
        ]);

        $profil = ProfileKlinik::firstOrCreate(
            [],
            ProfileKlinik::defaultAttributes()
        );

        $profil->update($request->only([
            'deskripsi_profil',
            'deskripsi_tentang',
            'isi_visi',
            'isi_misi',
            'deskripsi_umum',
            'deskripsi_laboratorium',
            'deskripsi_gigi',
        ]));

        return redirect()
            ->route('admin.profil.edit')
            ->with('success', 'Profil klinik berhasil diperbarui.');
    }
}
