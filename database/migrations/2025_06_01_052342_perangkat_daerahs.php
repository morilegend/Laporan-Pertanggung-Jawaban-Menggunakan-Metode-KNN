<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('perangkat_daerahs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_bidang');
            $table->string('nama_perangkat_daerah');
            $table->timestamps();

            $table->foreign('id_bidang')->references('id')->on('bidangs')->onDelete('cascade');
        });

        DB::table('perangkat_daerahs')->insert([
            // ID 1 = PPM
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Dinas Pendidikan Dan Kebudayaan', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Inspekorat Daerah Kabupaten Ogan Ilir', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Satuan Polisi Pamong Praja Dan pemadam Kebakaran', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Dinas Pemadam Kebakaran Dan Penyelamatan', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Badan Kepegawaian Dan Pengembangan Sumber Daya Manusia', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Badan Kesatuan Bangsa Dan Politik', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Dinas Sosial', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Badan Penanggulangan Bencana Daerah', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Dinas Pemberdayaan Dan Masyarakat Desa', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Dinas Kesehatan', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Rumah Sakit Umum Daerah', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Dinas Kependudukan Dan Pencatatan Sipil', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Dinas DPPKB3AD', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Dinas Perpustakaan Dan Arsip Daerah', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Kecamatan Muara Kuang', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Kecamatan Rantau Alai', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Kecamatan Pemulutan', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Kecamatan Pemulutan Barat', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 1, 'nama_perangkat_daerah' => 'Kecamatan Pemulutan Selatan', 'created_at' => now(), 'updated_at' => now()],

            // ID 2 = IKW
            ['id_bidang' => 2, 'nama_perangkat_daerah' => 'Pekerjaan Umum Dan Penataan Ruang', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 2, 'nama_perangkat_daerah' => 'Dinas Tenaga Kerja Dan Transmigrasi', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 2, 'nama_perangkat_daerah' => 'Perumahan Dan Kawasan Pemukiman', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 2, 'nama_perangkat_daerah' => 'Dinas PErhubungan', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 2, 'nama_perangkat_daerah' => 'Dinas Komunikasi Dan Informatika', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 2, 'nama_perangkat_daerah' => 'Kecamatan Indralaya', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 2, 'nama_perangkat_daerah' => 'Kecamatan Indralaya Selatan', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 2, 'nama_perangkat_daerah' => 'Kecamatan Indralaya Utara', 'created_at' => now(), 'updated_at' => now()],

            //ID 3 = Ekonomi Dan SDA
            ['id_bidang' => 3, 'nama_perangkat_daerah' => 'Badan Pengelolaan Keuangan Dan Daerah', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 3, 'nama_perangkat_daerah' => 'Badan Pendapatan Daerah', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 3, 'nama_perangkat_daerah' => 'Dinas Penanaman Modal Dan Perizinan Terpadu Satu Pintu', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 3, 'nama_perangkat_daerah' => 'Dinas Perikanan', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 3, 'nama_perangkat_daerah' => 'Dinas Pertanian Dan Ketahanan Pangan', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 3, 'nama_perangkat_daerah' => 'Badan Penelitian Dan Pengembangan Daerah', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 3, 'nama_perangkat_daerah' => 'Dinas Lingkungan Hidup Dan Pertahanan', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 3, 'nama_perangkat_daerah' => 'Dinas Pemuda, Olaharaga Dan Pariwisata', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 3, 'nama_perangkat_daerah' => 'Dinas Perindustrian, Perdagangan, Koperasi Dan UMKM', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 3, 'nama_perangkat_daerah' => 'Kecamatan Tanjung Batu', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 3, 'nama_perangkat_daerah' => 'Kecamatan Payamaran', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 3, 'nama_perangkat_daerah' => 'Kecamatan Lubuk Keliat', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 3, 'nama_perangkat_daerah' => 'Kecamatan Rambang Kuang', 'created_at' => now(), 'updated_at' => now()],

            //ID 4 = Sekretariat
            ['id_bidang' => 4, 'nama_perangkat_daerah' => 'Sekretaris DPRD Kabupaten Ogan Ilir', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 4, 'nama_perangkat_daerah' => 'Sekretaris Daerah Kabupaten Ogan Ilir', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 4, 'nama_perangkat_daerah' => 'Badan Perencanaan Dan Pembangunan Daerah', 'created_at' => now(), 'updated_at' => now()],

            //ID 5 = PPEPD
            ['id_bidang' => 5, 'nama_perangkat_daerah' => 'Kecamatan Sungai Pinang', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 5, 'nama_perangkat_daerah' => 'Kecamatan Kandis', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 5, 'nama_perangkat_daerah' => 'Kecamatan Tanjung Raja', 'created_at' => now(), 'updated_at' => now()],
            ['id_bidang' => 5, 'nama_perangkat_daerah' => 'Kecamtan Rantau Panjang', 'created_at' => now(), 'updated_at' => now()],

        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('perangkat_daerahs');
    }
};
