# VoltAcademic — Authentication & Authorization

Melanjutkan paket Database Engineering: semua master data, profil, KRS dan relasi tetap tersedia. Laravel 12, PHP >= 8.2, Composer, Node >= 22.12, SQLite.

## Upgrade project sebelumnya (Windows)

1. Ekstrak ZIP ini ke folder baru, di luar repository VoltAcademic.
2. Buka terminal di folder yang berisi `setup.php` dan `source`.
3. Jalankan (ganti path sesuai folder project Laravel yang memiliki file `artisan`):

```powershell
php setup.php --upgrade "C:\laragon\www\VoltAcademic"
```

Installer membuat cadangan `.env`, database SQLite standar, dan file yang ditimpa di folder saudara `VoltAcademic-backup-*`. Untuk MySQL/PostgreSQL atau lokasi SQLite khusus, buat backup database sendiri dahulu. Installer menjalankan migration tambahan, npm build, dan tes. APP_KEY dan data lama dipertahankan; tidak menjalankan migrate:fresh. File overlay yang namanya sama ditimpa, jadi simpan modifikasi lokal sebelum upgrade.

4. Masuk ke folder project dan buat admin pertama:

```powershell
cd C:\laragon\www\VoltAcademic
php artisan app:create-admin
php artisan serve
```

Isi nama, email, dan password saat diminta. Input password tersembunyi. Minimal 12 karakter, huruf besar/kecil dan angka. **Tidak ada akun/password bawaan.** Buka http://127.0.0.1:8000/login.

5. Login sebagai Admin, buka menu **Pengguna**, buat akun Operator dan Viewer untuk praktikum.

Jika sudah memiliki admin aktif, command menolak membuat admin lagi; gunakan menu Pengguna. Akun lama mendapatkan role viewer setelah migration. Jika email akun lama sudah ada, gunakan email berbeda untuk admin bootstrap; jangan menghapus akun/data lama.

## Project baru

Dari folder ekstraksi, jalankan `php setup.php`, lalu masuk ke folder `VoltAcademic` yang dibuat. Jalankan `php artisan app:create-admin` dan `php artisan serve`.

## Hak akses

| Kemampuan | Admin | Operator | Viewer |
|---|---|---|---|
| Dashboard, laporan, daftar dan detail akademik | Ya | Ya | Ya |
| CRUD mahasiswa, mata kuliah, prodi, dosen, keahlian | Ya | Ya | Tidak |
| Kelola profil, KRS, dan relasi keahlian | Ya | Ya | Tidak |
| Buat/edit akun, peran, status dan reset password | Ya | Tidak | Tidak |

Viewer adalah pembaca seluruh data akademik, bukan portal mahasiswa pribadi. Tidak ada registrasi publik. Akun dinonaktifkan, bukan dihapus. Admin tidak dapat menonaktifkan atau menurunkan perannya sendiri.

## Verifikasi dan pengumpulan

```powershell
php artisan migrate:status
php artisan route:list --except-vendor
php verify.php
npm run build
git status
git add .
git commit -m "ADD AUTHENTICATION DAN AUTHORIZATION"
git push
```

Jika memakai branch baru, buat dengan `git switch -c authentication-authorization` sebelum commit, kemudian `git push -u origin authentication-authorization`. Jalankan git dari root repository, bukan folder ekstraksi ZIP. Kirim link repository dan branch/commit yang berisi pekerjaan ini ke Edlink. Paket ini tidak otomatis melakukan commit, push, atau pengumpulan.

Jangan commit `.env`, database berisi data pengguna, backup, vendor, atau node_modules. Bukti pengujian paket ada di `docs/validation-auth/`; hasil `php verify.php` lokal ada di `docs/evidence/`. Penjelasan implementasi dan skenario praktikum: `docs/AUTHENTICATION_AUTHORIZATION.md` di project.
