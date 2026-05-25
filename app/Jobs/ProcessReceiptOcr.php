<?php

namespace App\Jobs;

use App\Models\Transaction;
use App\Services\ReceiptOcrService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessReceiptOcr implements ShouldQueue
{
    use Queueable;

    public Transaction $transaction;

    public int $timeout = 120;

    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction;
    }

    public function handle(ReceiptOcrService $ocr): void
    {
        try {
            $imagePath = $this->transaction->note_image;
            if (!$imagePath) {
                Log::warning("OCR skipped: no note_image for transaction {$this->transaction->id}");
                return;
            }

            $fullPath = Storage::disk('public')->path($imagePath);

            if (!file_exists($fullPath)) {
                Log::warning("OCR skipped: image not found at {$fullPath}");
                return;
            }

            $result = $ocr->analyze($fullPath);

            if (!$result['success']) {
                Log::error("OCR failed for transaction {$this->transaction->id}: {$result['error']}");
                return;
            }

            $data = $result['data'];
            $update = [];

            if ($data['type']) $update['type'] = $data['type'];
            if ($data['amount'] !== null) $update['amount'] = $data['amount'];
            if ($data['description']) $update['description'] = $data['description'];
            if ($data['date']) $update['date'] = $data['date'];

            $update['ocr_data'] = $data;
            $update['ocr_processed_at'] = now();

            $this->transaction->update($update);

            Log::info("OCR completed for transaction {$this->transaction->id}", $data);
        } catch (\Throwable $e) {
            Log::error("OCR job failed for transaction {$this->transaction->id}: {$e->getMessage()}");
            $this->transaction->update([
                'ocr_data' => null,
                'ocr_processed_at' => now(),
            ]);
        }
    }
}
