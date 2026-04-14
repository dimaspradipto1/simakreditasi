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
        Schema::create('kerja_samas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_studi_id')->constrained()->onDelete('cascade');
            $table->string('lembaga_mitra');
            $table->string('nama_kerjasama');
            $table->enum('bidang', ['Pendidikan', 'Penelitian', 'Pengabdian kepada Masyarakat']);
            $table->enum('tingkat', ['Internasional', 'Nasional', 'Lokal/Wilayah']);
            $table->text('manfaat')->nullable();
            $table->date('tgl_mulai');
            $table->date('tgl_berakhir');
            $table->text('bukti_mou')->nullable();
            $table->string('url_mou')->nullable();
            $table->string('file_mou')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kerja_samas');
    }
};
