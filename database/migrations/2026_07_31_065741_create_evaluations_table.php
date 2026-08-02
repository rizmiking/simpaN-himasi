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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            // Relasi ke Activity
            $table->foreignId('activity_id')->constrained('activities')->onDelete('cascade');

            $table->text('kendala');
            $table->text('solusi');
            $table->text('evaluasi');
            $table->text('saran')->nullable(); // Saran bisa opsional (boleh kosong)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
