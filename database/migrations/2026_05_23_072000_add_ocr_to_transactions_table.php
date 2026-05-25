<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->json('ocr_data')->nullable()->after('note_image');
            $table->timestamp('ocr_processed_at')->nullable()->after('ocr_data');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['ocr_data', 'ocr_processed_at']);
        });
    }
};
