<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'type',
        'amount',
        'description',
        'note_image',
        'date',
        'ocr_data',
        'ocr_processed_at',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'amount' => 'decimal:2',
            'ocr_data' => 'array',
            'ocr_processed_at' => 'datetime',
        ];
    }

    public function isOcrProcessed(): bool
    {
        return $this->ocr_processed_at !== null;
    }

    public function ocrSucceeded(): bool
    {
        return $this->isOcrProcessed() && $this->ocr_data !== null;
    }

    public function ocrFailed(): bool
    {
        return $this->isOcrProcessed() && $this->ocr_data === null;
    }
}
