<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('program_studis', function (Blueprint $table) {
            $table->id();
            // Data Program Studi
            $table->foreignId('fakultas_id')->constrained('fakultas')->cascadeOnDelete();
            $table->string('prodi_feeder')->nullable();
            $table->string('kode_prodi');
            $table->string('nama_prodi');
            $table->string('nama_singkat')->nullable();
            $table->string('tingkat_pendidikan'); 
            $table->string('kelompok_prodi'); 
            $table->string('kebutuhan_lulusan'); 
            $table->string('bulan_terima_mhs')->nullble();
            $table->integer('tahun_terima_mhs')->nullable();
            $table->boolean('status')->default(true); 

            // SK Akreditasi
            $table->string('akreditasi_badan')->nullable();
            $table->string('akreditasi_peringkat')->nullable();
            $table->string('akreditasi_no_sk')->nullable();
            $table->string('akreditasi_masa_berlaku')->nullable();
            $table->date('akreditasi_tgl_sk')->nullable();

            // SK Pendirian
            $table->string('pendirian_no_sk')->nullable();
            $table->date('pendirian_tgl_sk')->nullable();
            $table->string('pendirian_penandatangan')->nullable();
            $table->date('pendirian_tgl')->nullable();
            $table->string('pendirian_url_sk')->nullable();
            $table->string('pendirian_file_sk')->nullable();
            $table->string('logo')->nullable();

            // Alamat
            $table->text('alamat')->nullable();
            $table->string('kodepos', 10)->nullable();
            $table->string('telepon', 20)->nullable();
            $table->string('fax', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_studis');
    }
};
