# DocuSignPro - Sistem Manajemen Kontrak Digital

DocuSignPro adalah Sistem Manajemen Kontrak Digital berbasis web yang memudahkan pengelolaan dokumen dan penandatanganan kontrak secara digital. Aplikasi ini dibangun menggunakan antarmuka modern dengan Tailwind CSS dan sistem terintegrasi PHP serta MySQL.

## Fitur Utama

- **Sistem Autentikasi:** Dilengkapi dengan fitur _login_ dan _logout_ untuk mengunci akses ke dasbor (hanya untuk admin).
- **Manajemen Kontrak:** Memiliki fitur lengkap untuk menambah, mengedit (termasuk mengganti file), serta menghapus data kontrak dari sistem.
- **Tanda Tangan Digital Terintegrasi:** Menyediakan kanvas interaktif untuk melakukan tanda tangan langsung di layar menggunakan _mouse_ atau sentuhan, lalu menyimpannya secara digital.
- **Pembaruan Status Otomatis:** Status kontrak akan secara otomatis berubah menjadi "Selesai" dari "Menunggu TTD" setelah pengguna berhasil menyimpan tanda tangan digital.
- **Live Search:** Dilengkapi bilah pencarian responsif untuk menyaring data klien di tabel secara _real-time_.
- **Ekspor Data Beragam Format:** Mendukung pengeksporan daftar kontrak ke format PDF (didukung oleh html2pdf.js) dan Excel (didukung oleh SheetJS).
- **Pengelolaan File Otomatis:** Sistem dapat membuat folder `uploads/` secara otomatis untuk menampung dokumen baru dan akan otomatis menghapus _file_ lama dari server apabila data terkait dihapus atau diperbarui.

## Prasyarat & Instalasi

### 1. Kebutuhan Sistem

- Server web lokal seperti XAMPP, LAMP, atau Laragon.
- Browser web dengan koneksi internet aktif (untuk memuat CDN Tailwind CSS, animasi, dan pustaka JavaScript eksternal).

### 2. Pengaturan Database

- Buka aplikasi pengelola database Anda (seperti phpMyAdmin).
- Buat database baru dengan nama `db_kontrak`.
- _Catatan Ekstra: Anda perlu membuat tabel bernama `kontrak` di dalam database tersebut yang memuat setidaknya kolom untuk `id`, `nama_klien`, `tanggal`, `status`, `ttd`, dan `file_dokumen`_.

### 3. Konfigurasi Sistem

- Konfigurasi database berada pada _file_ `koneksi.php`. Sistem menggunakan bawaan `localhost` dengan _username_ `root` dan _password_ kosong secara otomatis.
- Letakkan semua berkas (_file_) ke dalam satu direktori di server lokal Anda (misalnya di folder `htdocs/docusignpro`).

## Kredensial Akses

Aplikasi memiliki akses _login_ bawaan yang telah ditetapkan (_hardcoded_). Gunakan data berikut untuk masuk ke dalam dasbor utama:

- **Username:** `admin`
- **Password:** `admin123`

## Struktur File Aplikasi

- `index.php` : Halaman utama berisikan panel manajemen kontrak, penanganan _upload_ berkas, serta sistem pemrosesan tanda tangan (membutuhkan sesi _login_ aktif).
- `koneksi.php` : Berkas inti penghubung antara skrip PHP dengan database MySQL `db_kontrak`.
- `login.php` : Antarmuka masuk berdesain _glassmorphism_ untuk memvalidasi identitas admin.
- `logout.php` : Skrip penutup sesi (_session destroy_) yang mengarahkan pengguna kembali ke halaman _login_ setelah keluar.
