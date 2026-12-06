<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArtikelController extends Controller
{
    // =====================================
    // MENAMPILKAN DAFTAR ARTIKEL
    // =====================================
    public function index()
    {
        // Menampilkan 2 artikel setiap halaman
        $artikels = Artikel::latest()->paginate(10);

        return view('admin.artikels.index', compact('artikels'));
    }


    // =====================================
    // MENAMPILKAN FORM TAMBAH ARTIKEL
    // =====================================
    public function create()
    {
        return view('admin.artikels.create');
    }


    // =====================================
    // MENYIMPAN ARTIKEL BARU
    // =====================================
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['judul', 'isi']);

        // Upload gambar artikel
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
                ->store('artikel', 'public');
        }

        Artikel::create($data);

        return redirect()->route('admin.artikels.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }


    // =====================================
    // MENAMPILKAN FORM EDIT ARTIKEL
    // =====================================
    public function edit($id)
    {
        $artikel = Artikel::findOrFail($id);

        return view('admin.artikels.edit', compact('artikel'));
    }


    // =====================================
    // MEMPERBARUI ARTIKEL
    // =====================================
    public function update(Request $request, $id)
    {
        $artikel = Artikel::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['judul', 'isi']);

        // Mengganti gambar jika ada gambar baru
        if ($request->hasFile('gambar')) {

            // Hapus gambar lama
            if ($artikel->gambar) {
                Storage::disk('public')->delete($artikel->gambar);
            }

            // Simpan gambar baru
            $data['gambar'] = $request->file('gambar')
                ->store('artikel', 'public');
        }

        $artikel->update($data);

        return redirect()->route('admin.artikels.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }


    // =====================================
    // MENGHAPUS ARTIKEL
    // =====================================
    public function destroy($id)
    {
        $artikel = Artikel::findOrFail($id);

        // Hapus gambar dari penyimpanan
        if ($artikel->gambar) {
            Storage::disk('public')->delete($artikel->gambar);
        }

        // Hapus data artikel
        $artikel->delete();

        return redirect()->route('admin.artikels.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }
}
