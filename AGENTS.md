# Development Notes

## Queue Worker (OCR Processing)

OCR nota (receipt) diproses via queue background. Sebelum upload nota, pastikan:

1. Isi `GEMINI_API_KEY` di `.env` — daftar gratis di https://aistudio.google.com/apikey
2. Jalankan queue worker agar OCR jalan otomatis:

```bash
php artisan queue:work
```

Queue worker harus berjalan di terminal terpisah bersamaan dengan server Laravel.

## Run Dev Server

```bash
php artisan serve
npm run dev
```

## Seeder Data

```bash
php artisan migrate:fresh --seed
```
