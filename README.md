# Aplikasi Laporan Pertanggungjawaban K-Means (LKPJ-KNN)

Aplikasi manajemen Laporan Keterangan Pertanggungjawaban (LKPJ) yang dibangun menggunakan framework **Laravel**. Aplikasi ini memungkinkan instansi untuk mengelola siklus pelaporan dokumen dan melakukan prediksi estimasi waktu penerimaan dokumen secara dinamis menggunakan algoritma *Machine Learning* **K-Nearest Neighbors (KNN)**.

## Fitur Utama
Aplikasi ini dilengkapi dengan berbagai fitur yang mendukung fleksibilitas dalam proses pengelolaan dan pelaporan dokumen:

1. **Multi-Role / Hak Akses Pengguna:**
   - **Admin:** Memiliki akses penuh untuk mengelola pengguna (manajemen *user* dan *role*), memantau dokumen, serta melihat *dashboard* dan hasil prediksi secara menyeluruh.
   - **Petugas:** Dapat melakukan validasi pada dokumen masuk, mengelola file penunjang, dan mengeksekusi algoritma KNN untuk memprediksi lama waktu dokumen akan diterima.
   - **Perangkat Daerah:** Memiliki akses yang diatur khusus untuk mengunggah dokumen LKPJ, melengkapi file penunjang, serta melacak status laporan mereka secara mandiri.

2. **Fleksibilitas Manajemen Data Dokumen (Dinamis):**
   - **Kategori Bidang/Daerah:** Pemisahan pengajuan dokumen berdasarkan bidang dan perangkat daerah tertentu.
   - **Manajemen Berkas Pendukung:** Pengelompokan file pendukung (*file penunjang*) agar laporan lebih terstruktur sebelum divalidasi.
   - **Pemantauan Status:** Menampilkan perkembangan dari laporan (seperti "Sedang Menunggu", "Diterima", dll).

3. **Komponen Inti Prediksi KNN:**
   - **Perekaman Data Historis:** Menyimpan riwayat lama waktu dokumen diproses hingga berstatus 'Diterima'.
   - **Penghitungan Jarak (Distance):** Menghitung selisih waktu antara tanggal pengajuan dokumen baru dengan data historis.
   - **Pencarian K-Terdekat:** Mengambil *K* buah data riwayat terdekat untuk mengkomputasi rata-rata waktu proses.
   - **Hasil & Estimasi:** Menampilkan hasil akhir berupa prediksi berapa hari dokumen akan diproses beserta prediksi tanggal pastinya.

---

## System Requirements

- **PHP: Versi 8.1 atau lebih baru**
- **Composer:** Sebagai *dependency manager* PHP.
- **Node.js & npm:** Untuk mengelola *build assets* antarmuka.
- **Database: MySQL atau MariaDB**

---
### 1. Clone Repository
```bash
git clone https://github.com/morilegend/Laporan-Pertanggung-Jawaban-Menggunakan-Metode-KNN.git
```

### 2. Instalasi Dependensi PHP
```bash
composer install
```

### 3. Instalasi Dependensi Node.js (Frontend)
```bash
npm install
```

### 4. Setup Environment
```bash
cp .env.example .env
```
*(Jangan lupa sesuaikan konfigurasi DB_DATABASE, DB_USERNAME, dan DB_PASSWORD di dalam file `.env` ini)*

### 5. Generate Application Key
```bash
php artisan key:generate
```

### 6. Migrasi Database (Setup Tabel & Seeder)
```bash
php artisan migrate --seed
```

### 7. Membangun Aset (Build Assets)
```bash
npm run build
```

### 8. Menjalankan Aplikasi
```bash
php artisan serve
```
Aplikasi sekarang dapat diakses melalui browser di alamat:
**[http://localhost:8000](http://localhost:8000)**

---
