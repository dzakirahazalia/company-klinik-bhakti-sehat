@extends('admin.template')

@section('title', 'Dashboard')

@section('content')

    <h2>Selamat Datang di Admin Dashboard</h2>

    <p>
        Halaman utama admin Klinik Bhakti Sehat Persada.
    </p>

    <div class="cards">

        <div class="card">
            <p>Total Data Pelayanan</p>
            <h3>{{ $jumlahPelayanan }}</h3>
        </div>

        <div class="card">
            <p>Total Data Admin</p>
            <h3>{{ $jumlahAdmin }}</h3>
        </div>

    </div>

@endsection
