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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            // Relasi ke Activity
            $table->foreignId('activity_id')->constrained('activities')->onDelete('cascade');
            // Relasi ke Committee (bisa null jika tugas belum di-assign ke siapa-siapa)
            $table->foreignId('committee_id')->nullable()->constrained('committees')->onDelete('set null');

            $table->string('nama_task');
            $table->text('deskripsi')->nullable();
            $table->date('deadline');
            // Status sesuai rancangan: To Do, Progress, Review, Done
            $table->enum('status', ['To Do', 'Progress', 'Review', 'Done'])->default('To Do');
            $table->timestamps();
        });

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
