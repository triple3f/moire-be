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
        Schema::create('master_student_performance', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('quiz_id')->nullable(); // Opsional: NULL jika hanya assignment
            $table->unsignedBigInteger('assignment_id')->nullable(); // Opsional: NULL jika hanya quiz
            $table->decimal('score', 5, 2)->nullable(); // Opsional: Belum dinilai
            $table->enum('status', ['completed', 'in_progress', 'missed'])->default('in_progress');
            $table->dateTime('submitted_at')->nullable(); // Opsional: Belum dikumpulkan
            $table->dateTime('graded_at')->nullable(); // Opsional: Belum dinilai
            $table->unsignedBigInteger('created_by_id')->nullable();
            $table->unsignedBigInteger('updated_by_id')->nullable();
            $table->unsignedBigInteger('deleted_by_id')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Foreign key constraints
            $table->foreign('student_id')->references('id')->on('master_student')->onDelete('cascade');
            $table->foreign('quiz_id')->references('id')->on('master_quiz')->onDelete('cascade');
            $table->foreign('assignment_id')->references('id')->on('master_assignment')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_student_performance');
    }
};
