# Book Review App

Aplikasi web sederhana untuk manajemen dan review koleksi buku, dibuat untuk assessment backend Timedoor.

---

## Fitur Utama

1. **List Buku dengan Filter & Search**
   - Tampilkan daftar buku dengan rata-rata rating dan jumlah voter.
   - Filter jumlah data per halaman (10–100).
   - Search berdasarkan judul buku atau nama author.
   - Pagination dinamis.

2. **Top 10 Most Famous Author**
   - Tampilkan 10 author dengan jumlah voter (rating > 5) terbanyak.

3. **Input Rating**
   - Form input rating: pilih author, pilih buku milik author, pilih rating (1–10).
   - Validasi relasi author-buku.
   - Setelah submit, redirect ke list buku.

---

## Instalasi & Setup

### Requirement
- PHP >= 8.1
- MySQL
- Composer

### Langkah Instalasi

1. **Clone repo**
   ```bash
   git clone <repo-url>
   cd book-review
   ```

2. **Install dependency**
   ```bash
   composer install
   ```

3. **Copy file environment**
   ```bash
   cp .env.example .env
   ```

4. **Atur koneksi database di `.env`**
   ```
   DB_DATABASE=book_review_db
   DB_USERNAME=root
   DB_PASSWORD=yourpassword
   ```

5. **Generate key**
   ```bash
   php artisan key:generate
   ```

6. **Migrate & seed data (akan generate 1000 author, 3000 kategori, 100.000 buku, 500.000 rating)**
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Jalankan server**
   ```bash
   php -S 127.0.0.1:8000 -t public
   ```
   _(Gunakan ini jika `php artisan serve` error di environment Linux)_

---

## Cara Menggunakan

- **List Buku:**  
  [http://127.0.0.1:8000/books](http://127.0.0.1:8000/books)
- **Top Author:**  
  [http://127.0.0.1:8000/authors/top](http://127.0.0.1:8000/authors/top)
- **Input Rating:**  
  [http://127.0.0.1:8000/ratings/create](http://127.0.0.1:8000/ratings/create)

---

## Catatan Optimasi

- Semua query berat (aggregate, filter, pagination) sudah dioptimasi dengan subquery dan index.
- Tidak menggunakan cache, sesuai permintaan assessment.
- Waktu load list buku (20–100 data per halaman) sekitar 2–3 detik untuk data besar, sudah optimal tanpa cache.
- Jika ingin performa lebih cepat, bisa tuning MySQL atau gunakan cache (di luar scope assessment).

### Query Utama (List Buku)
Contoh query SQL yang digunakan untuk list buku:
```sql
SELECT books.id, books.title, authors.name AS author_name,
       rating_stats.avg_rating, rating_stats.voter_count
FROM books
JOIN authors ON books.author_id = authors.id
LEFT JOIN (
    SELECT book_id, AVG(rating) AS avg_rating, COUNT(id) AS voter_count
    FROM ratings
    GROUP BY book_id
) AS rating_stats ON books.id = rating_stats.book_id
ORDER BY avg_rating DESC, books.title ASC
LIMIT 20 OFFSET 0;
```
- Query di atas sudah menggunakan subquery aggregate untuk performa optimal.

### Indexing & Tuning
- **Index penting:**
  - `books.id` (PK, otomatis)
  - `books.author_id` (otomatis dari foreign key)
  - `ratings.book_id` (**wajib di-index** untuk aggregate cepat)
  - `authors.id` (PK, otomatis)
- **Tuning MySQL:**
  - Pastikan buffer pool cukup besar untuk data besar.
  - Gunakan EXPLAIN untuk analisis query jika ingin tuning lebih lanjut.

### Tips Query & Debug
- Untuk debug query di Laravel, bisa gunakan:
  ```php
  \Log::info($query->toSql(), $query->getBindings());
  ```
- Untuk analisis performa, jalankan query di atas di MySQL dengan `EXPLAIN`.

---

## Kendala & Catatan

- Jika `php artisan serve` error di Linux, gunakan `php -S 127.0.0.1:8000 -t public`.
- Jika di Windows (bukan WSL), bisa langsung menggunakan `php artisan serve` untuk menjalankan server.
- Dokumentasi API bisa diakses via Swagger/Scribe jika diperlukan (lihat instruksi di repo).

---

## Author

Project ini dibuat untuk keperluan assessment Timedoor.  
Jika ada pertanyaan, silakan kontak via email atau GitHub.
