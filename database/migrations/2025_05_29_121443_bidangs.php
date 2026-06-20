<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('bidangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bidang');
            $table->timestamps();
        });

        DB::table('bidangs')->insert([
            ['nama_bidang' => 'PPM', 'created_at' => now(), 'updated_at' => now()],
            ['nama_bidang' => 'IKW', 'created_at' => now(), 'updated_at' => now()],
            ['nama_bidang' => 'Ekonomi dan SDA', 'created_at' => now(), 'updated_at' => now()],
            ['nama_bidang' => 'Sekretariat', 'created_at' => now(), 'updated_at' => now()],
            ['nama_bidang' => 'PPEPD', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('bidangs');
    }
};
