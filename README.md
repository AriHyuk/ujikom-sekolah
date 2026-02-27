# SIAKAD (Sistem Informasi Akademik)

SIAKAD adalah sistem manajemen informasi akademik sekolah berbasis web yang dirancang untuk mendigitalisasi dan menyederhanakan administrasi pendidik dan siswa. Dibangun menggunakan PHP Native dan MySQL, proyek ini mendemonstrasikan pemahaman mendalam tentang pengembangan web modern, dengan fokus kuat pada _modularity_, keamanan, dan UI/UX yang interaktif.

## 🚀 Fitur Utama

- **Role-Based Access Control (RBAC):** Pemisahan hak akses dan _dashboard_ yang jelas antara `Admin` (akses penuh CRUD) dan `Guru` (akses _read-only_ untuk master data, dan akses penuh untuk input nilai).
- **Manajemen Master Data:** Fitur CRUD lengkap untuk mengelola data Siswa, Guru, Mata Pelajaran, dan Kompetensi Keahlian.
- **Pengelolaan Nilai & Laporan:** Fitur bagi guru untuk menginput nilai (Pengetahuan & Keterampilan) dan mencetak laporan akademik otomatis (_Leger_ Nilai & Laporan Siswa).
- **Modern UI/UX:** Desain _responsive_ dan bersih menggunakan Bootstrap 5, diperkaya dengan:
  - **DataTables:** Pencarian, pengurutan, dan paginasi data secara instan tanpa _reload_ halaman.
  - **SweetAlert2:** Konfirmasi interaktif untuk aksi sensitif (seperti penghapusan data).
  - **Toastr:** Notifikasi _feedback_ (_success/error_) yang melayang elegan di sudut layar.

## 🛡️ Keamanan & Best Practices Terapan

- **Pencegahan SQL Injection:** Seluruh operasi _database_ telah dimigrasikan menggunakan struktur **Prepared Statements** (`mysqli_prepare`).
- **Keamanan Kredensial:** Konfigurasi _database_ dipisahkan dari kode sumber menggunakan _Environment Variables_ (`.env`).
- **Manajemen Sesi Terpusat:** Pengecekan sesi pengguna dan validasi _role_ dilakukan secara ketat pada setiap modul.
- **Arsitektur Modular:** Pemisahan _layout_ komponen (_header_, _sidebar_, _footer_) ke dalam direktori khusus untuk _maintainability_ kode (DRY _principle_).

## 🛠️ Tech Stack

- **Backend:** PHP (Native)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla & jQuery)
- **Framework UI:** Bootstrap 5.3 + Bootstrap Icons
- **Libraries Eksternal:** DataTables, SweetAlert2, Toastr

## 📦 Panduan Instalasi (Development)

1.  **Clone repository** ke dalam direktori server lokal Anda (misal: `htdocs` pada XAMPP):

    ```bash
    git clone https://github.com/username-anda/siakad-sekolah.git
    cd siakad-sekolah
    ```

2.  **Konfigurasi Environment:**
    Buat file `.env` di _root_ direktori proyek, dan sesuaikan dengan kredensial _database_ Anda:

    ```env
    DB_HOST=localhost
    DB_USER=root
    DB_PASS=
    DB_NAME=db_siakad_sekolah
    ```

3.  **Migrasi Database:**
    Buat _database_ baru di MySQL, lalu _import_ skema _database_ dari file `.sql` yang disediakan.

4.  **Jalankan Aplikasi:**
    Akses aplikasi melalui web browser di `http://localhost/siakad-sekolah`.

## 📸 Screenshots (Preview)

> 💡 **Tip Portofolio:** Masukkan screenshot dari aplikasi Anda di sini. Disarankan:
>
> 1. Halaman Dashboard Admin/Guru
> 2. Halaman Kelola Data (menunjukkan DataTables)
> 3. Pop-up SweetAlert saat mencoba menghapus data
> 4. Tampilan Cetak Laporan

---

_Dikembangkan oleh Ari Awaludin - Open for work & collaboration!_
