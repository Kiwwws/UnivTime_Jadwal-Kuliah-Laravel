# UnivTime — Sistem Manajemen Jadwal Kuliah & Tugas Mahasiswa

**UnivTime** adalah aplikasi web berbasis Laravel untuk membantu mahasiswa mengelola daftar mata kuliah, jadwal perkuliahan mingguan, serta daftar tugas dan *deadline* secara terstruktur.

## Anggota Tim & Pembagian Tugas
* **Anggota 1** — [Rizki Mardiansyah] (NIM: [10124036])
  * Setup repository & manajemen branch Git (`main`, `anggota-1`)
  * Sistem Autentikasi (Register, Login, Logout) & Dashboard ringkasan
  * Manajemen CRUD Data Mata Kuliah (`mata_kuliahs`)
* **Anggota 2** — Rafi Faris Faizi (NIM: 10124038)
  * Pengembangan pada branch `anggota-2`
  * Manajemen CRUD Jadwal Kuliah (`jadwals`)
  * Manajemen CRUD Daftar Tugas & Status (`tugas`)

## Fitur Utama
* **Autentikasi Pengguna:** Registrasi, login, dan logout dengan isolasi data per pengguna.
* **Dashboard Ringkasan:** Menampilkan total mata kuliah, total jadwal kuliah, dan jumlah tugas yang belum selesai.
* **Manajemen Mata Kuliah:** Tambah, lihat, ubah, dan hapus data mata kuliah.
* **Manajemen Jadwal Kuliah:** Pengaturan hari, jam mulai/selesai, ruangan, serta relasi ke mata kuliah.
* **Manajemen Tugas:** Pencatatan judul tugas, deskripsi, batas waktu (*deadline*), dan status penyelesaian (`Belum Selesai` / `Selesai`).

## Teknologi yang Digunakan
* **Backend:** PHP 8.3, Laravel 13
* **Database:** MySQL (Laragon)
* **Frontend:** Blade Template, Bootstrap 5
* **Version Control:** Git & GitHub

## Struktur Tabel Database
1. `users` — Menyimpan data akun pengguna.
2. `mata_kuliahs` — Menyimpan master data mata kuliah milik pengguna.
3. `jadwals` — Menyimpan jadwal perkuliahan yang berelasi dengan `users` dan `mata_kuliahs`.
4. `tugas` — Menyimpan daftar tugas kuliah yang berelasi dengan `users` dan `mata_kuliahs`.

## Cara Instalasi & Menjalankan Lokal
1. Clone repository ini:
   ```bash
   git clone [https://github.com/Kiwwws/UnivTime_Jadwal-Kuliah-Laravel.git](https://github.com/Kiwwws/UnivTime_Jadwal-Kuliah-Laravel.git) univtime
   cd univtime