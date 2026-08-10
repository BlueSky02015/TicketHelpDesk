# Helpdesk Ticket – PHP OOP + MySQL

Aplikasi sederhana untuk karyawan membuat dan mengelola ticket helpdesk.
Dibangun dengan native PHP (OOP), PDO, MySQL, HTML, CSS, dan JavaScript — tanpa framework.

## Struktur Proyek

```
helpdesk/
├── config/
│   └── Database.php        # Singleton koneksi PDO
├── models/
│   └── Ticket.php           # Model + query CRUD ke tabel tickets
├── controllers/
│   └── TicketController.php # Validasi & orkestrasi request
├── partials/
│   ├── header.php
│   └── footer.php
├── assets/
│   ├── css/style.css
│   └── js/script.js         # Konfirmasi delete
├── index.php                # List, search, filter, pagination
├── create.php                # Form buat ticket
├── edit.php                  # Form edit ticket
├── delete.php                 # Handler hapus ticket
├── database.sql              # Export database
└── README.md
```

## Kebutuhan Sistem

- PHP 8.0 atau lebih baru (dengan ekstensi PDO & pdo_mysql aktif)
- MySQL 5.7+ / MariaDB
- Web server: Apache/Nginx, atau cukup `php -S` untuk development

## Langkah Instalasi

1. **Clone / salin folder proyek** ke direktori server kamu, misalnya:

   ```
   htdocs/helpdesk        (XAMPP)
   ```

2. **Buat database** dengan mengimpor file `database.sql`:
   - Via phpMyAdmin: buat database baru (opsional, script sudah membuatnya otomatis) lalu import `database.sql`.
   - Via terminal:
     ```bash
     mysql -u root -p < database.sql
     ```
     Script ini akan membuat database beserta tabel `tickets` dan beberapa data contoh.

3. **Atur koneksi database** di `config/Database.php` jika kredensial MySQL kamu berbeda:

   ```php
   private string $host = 'localhost';
   private string $dbName = 'gfc';
   private string $username = 'root';
   private string $password = '';
   ```

4. **Jalankan aplikasi**:
   - Jika pakai XAMPP/Laragon, akses melalui:
     ```
     http://localhost/helpdesk/
     ```
   - Atau jalankan PHP built-in server dari dalam folder `helpdesk/`:~
     ```bash
     php -S localhost:8000
     ```
     lalu buka `http://localhost:8000/`

5. Selesai — aplikasi siap digunakan.

## Fitur

- **Ticket List** — tabel berisi Ticket ID, Subject, Category, Status, Created Date, dan Action.
- **Create Ticket** — subject, category, description wajib diisi; status otomatis `Open`.
- **Edit Ticket** — ubah subject, category, description, dan status.
- **Delete Ticket** — dengan dialog konfirmasi JavaScript sebelum data dihapus.
- **Search** — cari ticket berdasarkan subject.
- **Filter by Status** — Open / In Progress / Closed.
- **Pagination** — 5 ticket per halaman.
- **Total ticket count** ditampilkan di atas tabel.
- **Badge warna status**: Hijau (Open), Kuning (In Progress), Merah (Closed).
- **Responsive layout** — menyesuaikan tampilan di layar kecil.

## Catatan Teknis

- Semua query menggunakan **prepared statement (PDO)** untuk mencegah SQL Injection.
- Struktur kode mengikuti pola **OOP sederhana** (Model – Controller – View) tanpa framework, agar mudah dipahami dan dikembangkan.
- Validasi input dilakukan di sisi server (`TicketController::validate()`).
- Warna & style bisa disesuaikan lewat variabel CSS di `assets/css/style.css` (bagian `:root`).
