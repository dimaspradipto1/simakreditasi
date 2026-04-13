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
        Schema::create('fakultas', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis_fakultas', ['Fakultas', 'Jurusan']);
            $table->string('kode_fakultas');
            $table->string('nama_fakultas');
            $table->string('nama_singkat');
            $table->text('alamat');
            $table->string('kodepos');
            $table->string('telpon');
            $table->string('fax');
            $table->string('email');
            $table->string('website');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fakultas');
    }
};
