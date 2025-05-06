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
        Schema::create('departments', function (Blueprint $table) {
            $table->id(); // auto-increment, primary key (bigint in PostgreSQL)
            $table->string('name'); // varchar(255)
            $table->string('created_by_id', 20)->nullable(); // varchar(20), nullable
            $table->string('updated_by_id', 20)->nullable(); // varchar(20), nullable
            $table->string('deleted_by_id', 20)->nullable(); // varchar(20), nullable
            $table->timestamps(0); // created_at and updated_at with precision 0 for timestamp
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};