<?php

namespace App\Services;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class ReceiptOcrService
{
    protected string $apiKey;
    protected string $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
    }

    public function analyze(string $imagePath): array
    {
        $imageData = base64_encode(file_get_contents($imagePath));
        $mimeType = mime_content_type($imagePath);

        $prompt = <<<'PROMPT'
Anda adalah sistem OCR khusus untuk nota/kwitansi PDF, gambar nota, atau invoice bisnis kontraktor sipil di Indonesia.

Analisis gambar nota ini dan ekstrak informasi berikut dalam format JSON:
- type: "income" jika ini pemasukan/tagihan dibayar, "expense" jika ini pengeluaran/biaya
- amount: nominal dalam Rupiah (angka saja tanpa Rp, tanpa titik, tanpa koma desimal jika nol)
- description: keterangan transaksi yang jelas dan spesifik (maks 255 karakter), dalam Bahasa Indonesia
- date: tanggal transaksi (format YYYY-MM-DD). Jika tidak ada tanggal, gunakan hari ini.

Petunjuk:
- Jika nota mencatat pembayaran yang diterima (tagihan klien dibayar), type = "income"
- Jika nota mencatat pembayaran yang dilakukan (belanja, gaji, dll), type = "expense"
- Hapus "Rp", spasi, dan tanda baca dari nominal
- Jika nominal memiliki "Rp 1.500.000" maka hasilnya 1500000
- description harus informatif, contoh: "Pembayaran termin proyek gedung" atau "Pembelian besi beton"

Kembalikan HANYA JSON tanpa markdown, tanpa teks lain.
PROMPT;

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post("{$this->endpoint}?key={$this->apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                            [
                                'inline_data' => [
                                    'mime_type' => $mimeType,
                                    'data' => $imageData,
                                ],
                            ],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'temperature' => 0.1,
                ],
            ]);

            if ($response->failed()) {
                return $this->error("API request failed: {$response->status()} — {$response->body()}");
            }

            $body = $response->json();

            $text = $body['candidates'][0]['content']['parts'][0]['text'] ?? null;
            if (!$text) {
                return $this->error('No text in response');
            }

            $data = json_decode($text, true);
            if (!is_array($data)) {
                return $this->error('Invalid JSON from Gemini');
            }

            return [
                'success' => true,
                'data' => [
                    'type' => in_array($data['type'] ?? '', ['income', 'expense']) ? $data['type'] : null,
                    'amount' => is_numeric($data['amount'] ?? null) ? (float) $data['amount'] : null,
                    'description' => $data['description'] ?? null,
                    'date' => $this->validateDate($data['date'] ?? null),
                ],
            ];
        } catch (RequestException $e) {
            return $this->error("HTTP error: {$e->getMessage()}");
        } catch (\Throwable $e) {
            return $this->error("Unexpected error: {$e->getMessage()}");
        }
    }

    protected function validateDate(?string $date): ?string
    {
        if (!$date) return null;
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        return $d ? $d->format('Y-m-d') : null;
    }

    protected function error(string $message): array
    {
        return [
            'success' => false,
            'error' => $message,
            'data' => [
                'type' => null,
                'amount' => null,
                'description' => null,
                'date' => null,
            ],
        ];
    }
}
