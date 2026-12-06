<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    // Menampilkan dashboard admin
    public function index()
    {
        $jumlahAdmin = DB::table('admins')->count();

        // Menghitung jumlah data pelayanan
        if (Schema::hasTable('pelayanans')) {
            $jumlahPelayanan = DB::table('pelayanans')->count();
        } elseif (Schema::hasTable('pelayanan')) {
            $jumlahPelayanan = DB::table('pelayanan')->count();
        } else {
            $jumlahPelayanan = 0;
        }

        return view('admin.home', compact(
            'jumlahAdmin',
            'jumlahPelayanan'
        ));
    }
}
