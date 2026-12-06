<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profile_kliniks', function (Blueprint $table) {
            $table->id();

            $table->string('judul_profil');
            $table->text('deskripsi_profil');

            $table->string('judul_tentang');
            $table->text('deskripsi_tentang');

            $table->string('judul_visi');
            $table->text('isi_visi');

            $table->string('judul_misi');
            $table->text('isi_misi');

            $table->string('judul_layanan');

            $table->string('judul_umum');
            $table->text('deskripsi_umum');

            $table->string('judul_laboratorium');
            $table->text('deskripsi_laboratorium');

            $table->string('judul_gigi');
            $table->text('deskripsi_gigi');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profile_kliniks');
    }
};
