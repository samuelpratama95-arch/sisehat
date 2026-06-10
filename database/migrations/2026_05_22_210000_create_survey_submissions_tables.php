<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_submissions', function (Blueprint $table) {
            $table->id('id_submission');
            $table->unsignedBigInteger('id_umkm');
            $table->integer('id_user')->nullable();
            $table->string('nama_responden', 100);
            $table->string('periode', 20);
            $table->enum('tipe', ['employee', 'owner'])->default('employee');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_umkm')->references('id_umkm')->on('umkm')->onDelete('cascade');
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('set null');
        });

        Schema::create('survey_answers', function (Blueprint $table) {
            $table->id('id_answer');
            $table->unsignedBigInteger('id_submission');
            $table->integer('id_question');
            $table->unsignedTinyInteger('nilai');

            $table->foreign('id_submission')->references('id_submission')->on('survey_submissions')->onDelete('cascade');
            $table->foreign('id_question')->references('id_question')->on('questions')->onDelete('cascade');
            $table->unique(['id_submission', 'id_question']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_answers');
        Schema::dropIfExists('survey_submissions');
    }
};
