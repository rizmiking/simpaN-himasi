<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            // Relasi ke Activity
            $table->foreignId('activity_id')->constrained('activities')->onDelete('cascade');

            // Kategori dokumen
            $table->enum('kategori', ['Proposal', 'TOR', 'RAB', 'Rundown', 'Surat', 'LPJ']);

            // Menyimpan path file yang di-upload
            $table->string('file_path');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
