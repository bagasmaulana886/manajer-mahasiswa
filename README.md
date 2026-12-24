# Manajer Mahasiswa

Aplikasi Laravel 12 untuk mencatat kiriman, belanja dan tenggat tugas. Blade dan Alpine.js menggunakan sesi web. API memakai personal access token Sanctum dengan masa berlaku 30 hari. Waktu aplikasi Asia/Jakarta.

## Instalasi

Gunakan PHP 8.2+ dengan PDO MySQL, Composer 2, MySQL 8, dan Node.js 18+ bila membangun ulang aset. Buat basis data kosong dan akun MySQL khusus yang hanya punya akses ke basis data tersebut.

```sh
git clone https://github.com/bagasmaulana886/manajer-mahasiswa.git
cd manajer-mahasiswa
composer install
cp .env.example .env
php artisan key:generate
```

Pada PowerShell gunakan `Copy-Item .env.example .env`. Isi DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD di .env. Nama bawaan manajer_mahasiswa. Jangan commit file .env.

```sh
php artisan migrate
npm ci
npm run build
php artisan serve
```

Buka http://127.0.0.1:8000/register. Sanctum sudah terpasang di composer.json, config/sanctum.php dan migrasi personal_access_tokens sudah disertakan. Tidak perlu menjalankan install:api atau menerbitkan migrasi dua kali. Aset CSS dan Alpine.js hasil build disertakan agar Vercel bisa melayani file statis.

## Pemakaian

1. Daftar, lalu masukkan jumlah kiriman serta alokasi tabungan dan tagihan. Mingguan berlangsung 7 hari dan bulanan 30 hari, termasuk tanggal mulai. Hanya satu siklus aktif per akun. Profil menentukan mata uang siklus berikutnya tanpa mengonversi arsip.
2. Dashboard menampilkan saldo setelah pengeluaran serta batas harian. Sisa hari dihitung sampai tanggal akhir inklusif, minimal satu. Status safe berarti jatah harian setidaknya 80% dari jatah awal, warning jika di bawah itu atau saldo habis, dan over_budget jika negatif. UI membatasi rekomendasi belanja minimal nol. API tetap mengembalikan hasil pembagian bertanda.
3. Buka Kiriman untuk melihat rincian, memperbaiki atau menghapus transaksi, dan menutup siklus. Siklus tertutup atau kedaluwarsa hanya bisa dibaca.
4. Menu Tugas membuka formulir. Setelah menyimpan, jadwal diurutkan dari tenggat terlama yang terlewat, hari ini hingga mendatang. Tugas selesai ada di bagian akhir.

## API v1

Kirim Accept dan Content-Type application/json. Tambahkan Authorization Bearer diikuti token untuk semua rute kecuali pendaftaran dan login. Awali setiap path berikut dengan /api/v1.

| Metode dan path | Data atau hasil |
| --- | --- |
| POST /register | name, email, password, password_confirmation, opsional currency dan default_cycle_type |
| POST /login | email, password. Hasil token dan user |
| GET /me, POST /logout | Profil dan pencabutan token aktif |
| GET /cycles, GET /cycles/{id} | Riwayat, ringkasan dan transaksi |
| POST /cycles | cycle_type weekly atau monthly, start_date YYYY-MM-DD, incoming_amount, savings_allocation, fixed_bills_allocation. end_date dihitung otomatis |
| POST /cycles/{id}/close | Arsipkan |
| POST /cycles/{id}/expenses, PUT /expenses/{id} | amount, category, spent_on YYYY-MM-DD, note opsional |
| DELETE /expenses/{id} | Hapus lalu hitung ulang |
| GET /tasks?status=todo | Filter opsional todo, in_progress, done |
| POST /tasks, PUT /tasks/{id} | title, course, estimated_hours, priority low/medium/high, due_at YYYY-MM-DDTHH:mm, status |
| PATCH /tasks/{id}/toggle, DELETE /tasks/{id} | Ubah status selesai atau hapus |

## Pengujian dan produksi

Jalankan `php artisan test` memakai SQLite in-memory. Untuk MySQL gunakan database pengujian kosong khusus dengan DB_CONNECTION=mysql dan DB_DATABASE berbeda melalui environment proses. RefreshDatabase membangun ulang tabel pengujian. Jangan gunakan basis data produksi.

Vercel menggunakan api/index.php dan vercel.json. Tetapkan APP_KEY unik, APP_URL, dan DB_URL MySQL sebagai variabel rahasia pada proyek. Alternatifnya gunakan DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME dan DB_PASSWORD. Gunakan TLS sesuai penyedia dan MYSQL_ATTR_SSL_CA bila diperlukan. Jalankan `php artisan migrate --force` dari lingkungan tepercaya yang tersambung ke database tujuan sebelum menerima pengguna. Jangan mengekspos migrasi melalui endpoint web. Sesi dan cache memakai database. Tanpa konfigurasi database, versi produksi menonaktifkan formulir akun dan mengembalikan 503 untuk API.

### Cache pada Vercel

Gunakan direktori sementara yang dapat ditulis oleh fungsi PHP. Masukkan variabel berikut di pengaturan proyek Vercel.

```dotenv
APP_SERVICES_CACHE=/tmp/services.php
APP_PACKAGES_CACHE=/tmp/packages.php
APP_CONFIG_CACHE=/tmp/config.php
APP_EVENTS_CACHE=/tmp/events.php
APP_ROUTES_CACHE=/tmp/routes.php
VIEW_COMPILED_PATH=/tmp/framework/views
```

## Live Demo

Buka /demo.html untuk mencoba dashboard simulasi tanpa akun. Halaman statis ini memakai data contoh di sessionStorage tab pengunjung dan tidak mengakses API maupun data akun. Pilih Atur ulang untuk memulihkan data contoh. Semua rute data Laravel tetap membutuhkan autentikasi.

## TLS MySQL produksi

APP_ENV=production mewajibkan validasi sertifikat server MySQL dengan CA sistem atau berkas PEM tepercaya pada MYSQL_ATTR_SSL_CA. Gunakan nama DNS yang cocok dengan sertifikat. Koneksi fisik baru harus melaporkan Ssl_cipher dan TLSv1.2 atau TLSv1.3 sebelum menjalankan kueri aplikasi. Jangan menonaktifkan verifikasi bila koneksi ditolak. Periksa rantai sertifikat dan konfigurasi CA. Koneksi MySQL di lingkungan lokal tidak diubah.
