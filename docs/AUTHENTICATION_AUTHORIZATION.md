# Praktikum Authentication dan Authorization

## Alur authentication

Guest yang membuka /admin diarahkan ke /login. POST /login memvalidasi email dan password; `Auth::attempt` memeriksa hash password dan status aktif. Email dinormalisasi. Berhasil login: ID session diregenerasi dan redirect ke halaman tujuan. Kegagalan memakai pesan generik. Lima kegagalan per kombinasi email/IP dalam 60 detik memblokir percobaan berikutnya sampai jendela habis. Ini pembatasan aplikasi, bukan perlindungan menyeluruh terhadap serangan terdistribusi.

POST /logout memakai CSRF, melakukan logout, invalidate session, dan regenerate CSRF token. GET logout tidak disediakan. Form POST/PUT/PATCH/DELETE menggunakan @csrf dan method spoofing Laravel. Session cookie mengikuti config/session.php; production harus HTTPS, SESSION_SECURE_COOKIE=true, APP_DEBUG=false, dan cache/session bersama jika memakai beberapa server.

Akun nonaktif tidak dapat login dan ditolak pada request berikutnya untuk session yang sudah terbentuk. Middleware auth.session membandingkan hash password dan mengakhiri session lama setelah admin mereset password. Pengguna yang mengganti password akunnya sendiri juga perlu login ulang. Tidak ada registrasi publik, remember-me, atau reset email pada praktikum ini; reset dilakukan admin melalui menu Pengguna.

## Alur authorization

- AppServiceProvider mendaftarkan Gate view-academics, manage-academics dan manage-users.
- Semua route akademik /admin: auth → EnsureActiveAccount → auth.session → AuthorizeAcademicAccess.
- Middleware akademik mengizinkan hanya index/show/laporan/components sebagai aksi baca melalui GET/HEAD. Aksi lain, termasuk halaman create/edit, membutuhkan Gate manage-academics. Aksi baru dibatasi secara default.
- Route resource users memakai auth, active account, auth.session dan can:manage-users.
- @can menyembunyikan tombol/form yang tidak diizinkan. Middleware tetap menjadi penjaga utama terhadap akses URL langsung atau request buatan.
- role dan is_active tidak masuk $fillable User. Perubahan role hanya melalui controller admin dengan whitelist validasi. Password otomatis di-hash melalui cast hashed dan disembunyikan dari serialisasi.
- Update pengguna memakai transaction dan lock pada daftar admin aktif, lalu memeriksa ulang bahwa pelaku masih admin aktif. Admin dilarang menurunkan peran/menonaktifkan dirinya sendiri sehingga tetap ada admin aktif.

## Perubahan database

Migration 2026_12_11_000001 hanya menambah users.role (default viewer, index) dan users.is_active (default true). Migration users bawaan Laravel harus sudah ada; installer membuat scaffold Laravel 12 untuk instalasi baru. Data mahasiswa, dosen, KRS dan akun lama tidak dihapus. Rollback migration auth menghapus role/status sehingga jangan melakukannya selama kode auth masih digunakan.

## Skenario praktikum manual

1. Tanpa login, buka /admin/mahasiswa: redirect ke /login.
2. Login admin dengan password salah: pesan generik. Ulangi lima kali, lalu percobaan berikutnya diblokir selama jendela 60 detik.
3. Login benar: dashboard menampilkan nama dan peran akun.
4. Buat akun Operator dan Viewer di Pengguna. Validasi email unik, password confirmation, role whitelist, dan panjang/kekuatan password.
5. Operator menjalankan CRUD seluruh resource serta profil/KRS. /admin/users dan request ubah role ditolak 403.
6. Viewer membuka daftar/detail/laporan. Tombol tambah/edit/delete tidak tampil. URL create/edit dan POST/PUT/PATCH/DELETE langsung tetap 403.
7. Admin reset password akun lain. Session lama ditolak pada request terlindungi berikutnya; login kembali dengan password baru berhasil.
8. Admin menonaktifkan akun lain. Login atau session aktif akun tersebut ditolak. Admin sendiri tidak dapat menonaktifkan/menurunkan peran akun sendiri.
9. Logout lalu kembali ke halaman terlindungi: perlu login lagi. POST tanpa token CSRF ditolak 419.
10. Jalankan php verify.php untuk regresi CRUD dan seluruh feature test. Dokumentasikan route:list aktual dari folder docs/evidence.

Pengujian otomatis menggunakan SQLite terisolasi :memory:, bukan database pengguna. MySQL/PostgreSQL dan perilaku concurrency lintas koneksi belum diuji pada paket ini.
