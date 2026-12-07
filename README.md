# Aplikasi Manajemen Buku (Laravel + PostgreSQL + Docker)

Aplikasi web CRUD Manajemen Buku berbasis Laravel dan PostgreSQL yang dikemas menggunakan Docker agar dapat dijalankan langsung di komputer lain tanpa instalasi PHP, Composer, maupun database lokal.

**Identitas Mahasiswa:**
- Nama: Bonifasius
- NIM: (Isi NIM kamu)

## Prasyarat
- Git
- Docker & Docker Compose (Docker Desktop di Windows/macOS atau Docker Engine di Linux)

> **Catatan:** Tidak perlu menginstal PHP, Composer, XAMPP, Node.js, atau PostgreSQL di komputer lokal.

## Cara Menjalankan Project

1. Clone repository ini:
   ```bash
   git clone [https://github.com/BonifasiusDjati/laravel-buku.git]
   cd laravel-buku
   ```

2. Build dan jalankan seluruh container:
   ```bash
   docker compose up -d --build
   ```
   *(Pada build pertama butuh beberapa menit untuk menyiapkan image PHP dan dependensi Laravel. Setelah selesai, tunggu sekitar 10 detik agar migrasi database otomatis selesai).*

3. Akses melalui browser:
   - **Aplikasi Manajemen Buku:** http://localhost:8000
   - **Adminer (Database GUI):** http://localhost:8080

## Kredensial Login Adminer
- **System:** PostgreSQL
- **Server:** `db-postgres`
- **Username:** `postgres`
- **Password:** `belajar`
- **Database:** `belajar`

## Menghentikan Aplikasi
```bash
docker compose down
```