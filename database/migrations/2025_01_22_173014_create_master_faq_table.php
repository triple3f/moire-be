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
        Schema::create('master_faq', function (Blueprint $table) {
            $table->id(); // auto-increment, primary key (bigint in PostgreSQL)
            $table->string('lang'); // varchar(255)
            $table->text('answer'); // text type for larger content
            $table->text('question'); // text type for larger content
            $table->string('category'); // varchar(255)
            $table->integer('status')->default(0)->comment('0->no ; 1->yes');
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
        Schema::dropIfExists('master_faq');
    }
};	