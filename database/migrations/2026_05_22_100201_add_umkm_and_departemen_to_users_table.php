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
        // Menggunakan Schema::table karena memodifikasi tabel users bawaan Laravel
        Schema::table('users', function (Blueprint $table) {
            // Tempatkan foreign key tepat setelah kolom id utama bawaan Laravel
            $table->foreignId('id_umkm')->after('id')->constrained('umkm', 'id_umkm')->onDelete('cascade');
            $table->foreignId('id_departemen')->nullable()->after('id_umkm')->constrained('departemen', 'id_departemen')->onDelete('set null');
            
            // Kolom tambahan demografi responden sesuai UI kuesioner Anda
            $table->string('gender', 20)->after('password');
            $table->integer('age')->after('gender');
            $table->string('role', 50)->default('Employee')->after('age');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['id_umkm']);
            $table->dropForeign(['id_departemen']);
            $table->dropColumn(['id_umkm', 'id_departemen', 'gender', 'age', 'role']);
        });
    }
};