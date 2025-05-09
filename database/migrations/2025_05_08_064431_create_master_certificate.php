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
        Schema::create('master_certificate', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable(); // Opsional: Deskripsi sertifikat
            $table->string('file_url', 500)->nullable(); // Opsional: Link ke file sertifikat
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('issued_by');
            $table->date('issued_date')->nullable(); // Opsional: Tanggal sertifikat dikeluarkan
            $table->unsignedBigInteger('created_by_id')->nullable();
            $table->unsignedBigInteger('updated_by_id')->nullable();
            $table->unsignedBigInteger('deleted_by_id')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('student_id')->references('id')->on('master_student')->onDelete('cascade');
            $table->foreign('issued_by')->references('id')->on('master_instructor')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_certificate');
    }
};
