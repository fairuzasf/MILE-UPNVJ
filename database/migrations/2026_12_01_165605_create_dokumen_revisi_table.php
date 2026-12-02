<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_revisi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dokumen_id')->constrained('submissions')->cascadeOnDelete();
            $table->integer('versi')->default(1);
            $table->string('nama_file');
            $table->string('file_path');
            $table->integer('ukuran_kb')->default(0);
            $table->text('catatan_revisi')->nullable();
            $table->boolean('is_arsip')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_revisi');
    }
};