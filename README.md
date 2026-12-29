# Helpdesk Tiket

Aplikasi tiket keluhan berbasis PHP native (PDO) dan MySQL/MariaDB.

Alur: pelanggan membuat tiket, admin menanggapi, lalu admin mengubah status **Baru → Diproses → Selesai**.

## Cara menjalankan

Kebutuhan: PHP 8.1+ dengan ekstensi `pdo_mysql` dan `mbstring`, serta MySQL 8 atau MariaDB 10.4+. XAMPP dengan PHP 8.1+ sudah mencukupi.

1. Salin folder ini ke `htdocs/helpdesk-tiket`.
2. Impor `database/helpdesk.sql` lewat phpMyAdmin, atau `mysql -u root -p < database/helpdesk.sql`.
3. Sesuaikan `config/database.php` bila user/password database berbeda.
4. Buka `http://localhost/helpdesk-tiket/`.

Tanpa Apache (hanya untuk pengembangan): `php -S localhost:8000`, lalu buka `http://localhost:8000`.

## Akun demo

| Peran | Email | Password | Halaman |
|---|---|---|---|
| Admin | admin@helpdesk.test | admin123 | `/admin/login.php` |
| Pelanggan | dhani@helpdesk.test | user12345 | `/login.php` |

Pelanggan baru dapat mendaftar sendiri. Hapus akun demo sebelum dipakai sungguhan.

## Fitur

- Pelanggan: daftar akun, membuat tiket, melihat tiket sendiri, membalas tanggapan.
- Admin: melihat dan memfilter semua tiket, menanggapi, memajukan status.
- Status hanya bisa maju satu langkah, dan setiap perubahan tercatat (siapa dan kapan).
- Tiket berstatus Selesai tidak menerima tanggapan baru.

## Tabel database

| Tabel | Isi |
|---|---|
| `admins` | Akun admin |
| `users` | Akun pelanggan |
| `tickets` | Tiket keluhan dan statusnya, milik satu `users` |
| `ticket_replies` | Tanggapan dari admin atau pelanggan |
| `ticket_status_logs` | Riwayat perubahan status |

## Keamanan

- Password disimpan dengan `password_hash()` dan dicek dengan `password_verify()`.
- Semua query memakai prepared statement; semua keluaran di-escape.
- Token CSRF pada setiap formulir, dan session ID diganti saat login.
- Pelanggan tidak dapat membuka tiket milik pelanggan lain.

Belum tersedia: pembatasan percobaan login, lampiran file, dan notifikasi email.
