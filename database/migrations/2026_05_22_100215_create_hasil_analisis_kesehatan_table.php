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
        Schema::create('hasil_analisis_kesehatan', function (Blueprint $table) {
            $table->id('id_analisis');
            $table->foreignId('id_umkm')->constrained('umkm', 'id_umkm')->onDelete('cascade');
            $table->string('periode', 20); // Contoh: 'Q3 2023'
            $table->decimal('skor_total_kesehatan', 4, 2);
            
            // 6 Pilar Mean & Standar Deviasi (SD) untuk Kebutuhan Grafik Radar & Card Analisis Faktor
            $table->decimal('avg_ov', 3, 2);  $table->decimal('sd_ov', 3, 2)->default(0);
            $table->decimal('avg_ldi', 3, 2); $table->decimal('sd_ldi', 3, 2)->default(0);
            $table->decimal('avg_ins', 3, 2); $table->decimal('sd_ins', 3, 2)->default(0);
            $table->decimal('avg_ops', 3, 2); $table->decimal('sd_ops', 3, 2)->default(0);
            $table->decimal('avg_weq', 3, 2); $table->decimal('sd_weq', 3, 2)->default(0);
            $table->decimal('avg_ect', 3, 2); $table->decimal('sd_ect', 3, 2)->default(0);
            
            // Ringkasan Komposisi Sampel Responden (UI Dashboard Ringkasan Sampel)
            $table->integer('total_responden');
            $table->integer('total_laki_laki');
            $table->integer('total_perempuan');
            
            $table->string('status_keseluruhan', 50); // Contoh: 'STABIL', 'KRITIS', 'PERLU PERHATIAN'
            $table->timestamps();

            // Memastikan data analisis per UMKM tidak duplikat di periode yang sama
            $table->unique(['id_umkm', 'periode']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_analisis_kesehatan');
    }
};