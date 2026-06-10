<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('survey_submissions', function (Blueprint $table) {
            $table->unsignedTinyInteger('gender')->nullable()->after('nama_responden');
        });
    }

    public function down(): void
    {
        Schema::table('survey_submissions', function (Blueprint $table) {
            $table->dropColumn('gender');
        });
    }
};
