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
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('perangkat_daerah_id')->constrained('perangkat_daerahs')->onDelete('cascade');
            $table->year('tahun');
            $table->string('file_upload');
            $table->enum('status', ['Diterima', 'Ditolak', 'Sedang Menunggu'])->default('Sedang Menunggu');
            $table->text('keterangan')->nullable();
            $table->datetime('tanggal_diterima')->nullable();
            $table->timestamps();
            $table->boolean('hardcopy')->nullable();
            $table->boolean('softcopy')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};
