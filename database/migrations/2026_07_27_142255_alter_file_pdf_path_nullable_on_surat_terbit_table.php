<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB; // Tambahkan ini

return new class extends Migration
{
    public function up(): void
    {
        // Memaksa MySQL secara langsung tanpa perantara Schema Builder Laravel
        DB::statement('ALTER TABLE surat_terbit MODIFY file_pdf_path VARCHAR(255) NULL;');
    }

    public function down(): void
    {
        // Mengembalikan ke NOT NULL jika di-rollback
        DB::statement('ALTER TABLE surat_terbit MODIFY file_pdf_path VARCHAR(255) NOT NULL;');
    }
};