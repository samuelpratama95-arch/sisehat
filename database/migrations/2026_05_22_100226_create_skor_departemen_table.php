<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('skor_departemen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_departemen')->constrained('departemen', 'id_departemen')->onDelete('cascade');
            $table->string('periode', 20);
            $table->decimal('skor_kesehatan', 3, 2);
            $table->string('status', 50); // Contoh: 'SEHAT', 'MODERAT', 'PERLU PERHATIAN'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skor_departemen');
    }
};