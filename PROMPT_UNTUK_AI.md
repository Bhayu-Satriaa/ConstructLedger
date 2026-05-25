
Anda sedang membantu mengerjakan project **Buku Kas Kontraktor Sipil** — aplikasi pencatatan keuangan pribadi berbasis web yang ditujukan untuk kontraktor sipil/konstruksi di Indonesia (bangunan gedung, jalan, drainase, jembatan, dll).

---

## Tech Stack

- **Backend:** Laravel 13.x (PHP 8.3+)
- **Frontend:** Blade templating (server-rendered) + Tailwind CSS 4.x
- **Database:** SQLite
- **Build Tool:** Vite 8.x dengan laravel-vite-plugin
- **OCR Service:** Google Gemini 2.5 Flash API
- **Queue:** Laravel Queue (database driver) untuk background OCR

---

## Struktur Direktori Utama

```
app/
├── Http/Controllers/TransactionController.php   # Semua logic bisnis
├── Jobs/ProcessReceiptOcr.php                    # Queue job OCR (async)
├── Models/Transaction.php                        # Model transaksi
└── Services/ReceiptOcrService.php                # Service OCR (Gemini API)

config/
├── services.php                                  # Registrasi Gemini API key

database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 2026_05_23_071628_create_transactions_table.php
│   └── 2026_05_23_072000_add_ocr_to_transactions_table.php
└── seeders/
    └── TransactionSeeder.php                     # Data dummy 3 bulan

resources/views/
├── layouts/app.blade.php                         # Layout utama
├── dashboard.blade.php                           # Dashboard bulan ini
├── monthly.blade.php                             # Laporan per bulan
├── welcome.blade.php                             # Halaman awal
└── transactions/
    ├── index.blade.php                           # Daftar transaksi
    ├── create.blade.php                          # Form tambah + upload nota
    └── edit.blade.php                            # Edit + hasil OCR

routes/web.php                                    # Semua routes
```

---

## Database

**Tabel `transactions`** (tabel bisnis utama):

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint (PK) | Auto-increment |
| type | enum('income','expense') | Pemasukan atau pengeluaran |
| amount | decimal(15,2) | Jumlah uang (Rupiah) |
| description | string(255) | Keterangan transaksi |
| note_image | string(255) | Nullable — path foto nota yang diupload |
| ocr_data | json | Nullable — hasil ekstraksi OCR (type, amount, description, date) |
| ocr_processed_at | timestamp | Nullable — kapan OCR terakhir diproses |
| date | date | Tanggal transaksi |

**Relasi:** `transactions` tidak memiliki foreign key — ini aplikasi single-user.

---

## Routes & Controller

Semua logic ada di `TransactionController.php`:

| Method | URI | Fungsi |
|---|---|---|
| GET | `/` | Dashboard — ringkasan bulan ini (total income/expense/net + 10 transaksi terakhir) |
| GET | `/transactions` | Daftar semua transaksi (paginate 15) |
| GET | `/transactions/create` | Form tambah transaksi + upload nota |
| POST | `/transactions` | Simpan transaksi baru + OCR otomatis |
| GET | `/transactions/{id}/edit` | Form edit + tampilkan hasil OCR |
| PUT | `/transactions/{id}` | Update transaksi |
| DELETE | `/transactions/{id}` | Hapus transaksi |
| GET | `/monthly` | Laporan per bulan (parameter ?month=&year=) |

---

## Fitur-Fitur

1. **Dashboard** — Menampilkan ringkasan keuangan bulan berjalan (total pemasukan, pengeluaran, saldo bersih) dengan progress bar visual dan 10 transaksi terbaru.

2. **CRUD Transaksi** — Create, Read, Update, Delete transaksi dengan tipe (income/expense), jumlah, deskripsi, tanggal, dan upload foto nota.

3. **OCR Nota Otomatis** — Saat upload foto nota/resi, sistem otomatis memanggil Google Gemini API untuk mengekstrak: tipe (income/expense), jumlah (Rupiah), deskripsi, dan tanggal. Hasil OCR langsung mengisi form.

4. **Status OCR** — Setiap transaksi dengan nota menampilkan badge status: "OCR selesai" (hijau), "OCR gagal" (merah), atau "Diproses" (kuning).

5. **Tampilan Hasil OCR** — Di halaman edit, hasil OCR ditampilkan di info box biru sebagai referensi.

6. **Viewer Nota** — Link "Lihat" di setiap tabel untuk membuka foto nota di tab baru.

7. **Laporan Bulanan** — Navigasi prev/next antar bulan, menampilkan total pemasukan, pengeluaran, dan laba/rugi bersih.

8. **Seeder Realistis** — Data dummy 3 bulan transaksi kontraktor sipil (pembayaran proyek, material, upah, operasional).

---

## Alur Proses OCR

1. User upload foto nota di form create
2. Controller `store()` menerima file, simpan ke `storage/app/public/notes/`
3. Panggil `ReceiptOcrService::analyze()` yang:
   - Mengirim gambar sebagai base64 ke Gemini API
   - Prompt dalam Bahasa Indonesia meminta ekstraksi type, amount, description, date
   - Menerima response JSON
4. Jika sukses: field transaksi diisi otomatis dari hasil OCR, `ocr_data` dan `ocr_processed_at` disimpan
5. Jika gagal: fallback ke input manual user (atau default)
6. User di-redirect ke halaman edit untuk verifikasi

**Catatan:** Ada juga `ProcessReceiptOcr` job untuk OCR async via queue, tapi controller saat ini menggunakan OCR inline (synchronous).

---

## Hal yang Perlu Diperhatikan Saat Berkontribusi

- Semua view menggunakan Bahasa Indonesia
- Tidak ada CSS framework JS — murni Tailwind utility classes via CDN
- Styling menggunakan color palette `primary` (indigo) kustom
- Tidak ada JavaScript framework — pure Blade server-rendered HTML
- Tidak ada user-scoping (single-user app — transactions tidak berelasi ke users)
- Gunakan `php artisan queue:work` untuk menjalankan background OCR
- Isi `GEMINI_API_KEY` di `.env` untuk fitur OCR (daftar gratis di https://aistudio.google.com/apikey)
- Setup: `composer install && npm install && cp .env.example .env && php artisan key:generate && php artisan migrate --seed`
- Dev: `php artisan serve` + `npm run dev` (di terminal terpisah)
