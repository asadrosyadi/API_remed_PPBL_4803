# AgriSense Kabupaten Bandung - REST API (Soal 2.3)

Laravel 12 + Sanctum + MySQL/MariaDB. Database `asesmen2_3_agrisense` sudah dibuat dan terisi data contoh.

## Database

1. Nyalakan MySQL (XAMPP Control Panel -> Start pada MySQL, port 3306).
2. Database `asesmen2_3_agrisense` di laptop ini sudah siap. Di laptop lain, pilih salah satu:
   - Impor `database/asesmen2_3_agrisense.sql` lewat phpMyAdmin atau `mysql -uroot < database/asesmen2_3_agrisense.sql`; atau
   - Buat database kosong bernama `asesmen2_3_agrisense` lalu jalankan `php artisan migrate:fresh --seed`.
3. Koneksi ada di `.env` (`DB_HOST=127.0.0.1`, `DB_USERNAME=root`, `DB_PASSWORD=` kosong). Sesuaikan jika MySQL memakai password.

## Menjalankan

    php artisan serve --host=0.0.0.0 --port=8000

Alamat untuk mahasiswa: `http://<IP-laptop-dosen>:8000/api` (cek IP dengan `ipconfig`).
Izinkan port 8000 di Windows Firewall. Uji di browser HP: `http://<IP>:8000/api/sensor`.

Kebutuhan PHP >= 8.2 dengan ekstensi pdo_mysql, mbstring, fileinfo, openssl.

## Akun uji

| Role | Email | Password |
|---|---|---|
| admin | admin@agrisense.test | admin123 |
| petani | petani1@agrisense.test | password123 |
| petani | petani2@agrisense.test | password123 |

Reset data ke kondisi awal: `php artisan migrate:fresh --seed`

## Format response

- Login/registrasi: `{"message", "token", "user": {id, name, email, role}}`
- `GET /me`: `{"data": {id, name, email, role}}`
- Daftar: `{"data": [...]}`; detail/tambah/ubah: `{"data": {...}}` (+ `message` untuk tambah/ubah)
- Hapus/logout: `{"message"}`
- Error: `{"message"}`; validasi 422: `{"message", "errors": {field: [...]}}`
- Kode status: 200/201 berhasil, 401 belum login atau login salah, 403 tidak berhak, 404 tidak ditemukan, 409 email sudah terdaftar, 422 validasi gagal.
- File upload (maks 2 MB) diakses lewat URL pada field `file_url` (folder `public/uploads/laporan`).
- Ubah data dengan file: `POST /api/laporan/{id}` + field `_method=PATCH` (multipart).
