# Kios Arieflukman - Inventory System (Laravel)

File di folder ini adalah "lapisan" yang ditimpa ke proyek Laravel 11/12 baru.

## Cara pasang
1. Buat proyek baru:
   composer create-project laravel/laravel kios-arieflukman
2. Salin SEMUA isi folder ini ke dalam folder kios-arieflukman (timpa file yang sama, mis. app/Models/User.php, routes/web.php).
3. Buat database kosong `db_inventaris_utama` di MySQL, lalu edit .env:
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_inventaris_utama
   DB_USERNAME=root
   DB_PASSWORD=
   APP_LOCALE=id
4. Jalankan:
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
5. Buka http://127.0.0.1:8000

## Akun contoh
- Super Admin: superadmin@kios.test / superadmin123
- Admin:       admin@kios.test / admin123
- User:        user@kios.test / user123
(Segera ganti password lewat menu Pengaturan.)

## Hak akses
| Fitur                              | User | Admin | Super Admin |
|------------------------------------|:----:|:-----:|:-----------:|
| Dashboard, lihat barang & laporan  |  v   |   v   |      v      |
| Tambah / edit / hapus barang       |      |   v   |      v      |
| Kelola kategori, unduh laporan CSV |      |   v   |      v      |
| Kelola pengguna & role             |      |       |      v      |
