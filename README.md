---

# PPDB SMK Taruna Swasta

Aplikasi **PPDB SMK** ini adalah sistem pendaftaran peserta didik baru berbasis web yang memudahkan calon siswa untuk mendaftar secara online, serta memudahkan admin sekolah dalam mengelola data pendaftaran.

## Fitur

### Untuk Siswa

* Formulir pendaftaran online lengkap dengan:

  * Data diri siswa
  * Data orang tua
  * Upload berkas (Foto 3x4, Kartu Keluarga, Ijazah/SKL, Raport)
* Validasi input untuk memastikan semua data wajib diisi
* Upload file aman dengan format PDF/JPG

### Untuk Admin

* Login admin untuk mengakses dashboard
* Melihat daftar pendaftar secara lengkap
* Mengelola data pendaftar, termasuk:

  * Melihat detail data siswa
  * Mengunduh berkas yang diupload
  * Mengubah status pendaftaran jika diperlukan

## Teknologi yang Digunakan

* **Backend:** PHP
* **Database:** MySQL
* **Frontend:** HTML, CSS (Modern & Responsif)
* **File Upload:** PHP `$_FILES` untuk menyimpan dokumen peserta

## Struktur Folder

```
ppdb-smk/
│
├─ config/
│   └─ database.php        # Koneksi ke database MySQL
│
├─ pendaftar/
│   ├─ form_daftar.php     # Formulir pendaftaran
│   └─ proses_daftar.php   # Proses simpan data ke database
│
├─ admin/
│   ├─ login_admin.php     # Login admin
│   └─ dashboard.php       # Dashboard admin untuk kelola pendaftar
│
├─ uploads/                # Folder untuk menyimpan file yang diupload
│
└─ index.php               # Halaman depan / landing page
```

## Instalasi & Setup

1. **Clone repository**

   ```bash
   git clone https://github.com/username/ppdb-smk.git
   ```
2. **Setup Database**

   * Buat database baru, misal `ppdb_smk`.
   * Import file SQL jika tersedia (`ppdb_smk.sql`) untuk membuat tabel:

     * `pendaftar` (data siswa)
     * `orang_tua` (data orang tua)
     * `berkas` (upload berkas)
     * `admin` (login admin)
3. **Konfigurasi koneksi**

   * Buka `config/database.php` dan sesuaikan username, password, dan nama database:

     ```php
     <?php
     $conn = mysqli_connect("localhost", "root", "", "ppdb_smk");
     if (!$conn) {
         die("Koneksi gagal: " . mysqli_connect_error());
     }
     ?>
     ```
4. **Jalankan aplikasi**
   * Akses melalui browser: `ppdb-smk.gamer.gd`

## Cara Menggunakan

1. **Siswa**

   * Buka halaman `form_daftar.php` dan isi data diri, data orang tua, dan upload berkas.
   * Klik tombol **Kirim Pendaftaran**.
2. **Admin**

   * Login menggunakan akun admin di `login_admin.php`.
   * Masuk ke dashboard untuk melihat semua pendaftar dan download berkas.

## Kontribusi

Jika Anda ingin berkontribusi pada proyek ini:

1. Fork repository ini.
2. Buat branch baru: `git checkout -b fitur-baru`.
3. Commit perubahan Anda: `git commit -m "Menambahkan fitur X"`.
4. Push ke branch: `git push origin fitur-baru`.
5. Buat Pull Request.

## Lisensi

MIT License © 2025 [reza,danil,mulky]


Apakah mau saya buat versi itu juga?
