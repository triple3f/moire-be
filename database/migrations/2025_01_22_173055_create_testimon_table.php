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
        Schema::create('content_testimon', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key (bigserial in PostgreSQL)
            $table->string('user_name'); // varchar(255) for user_name
            $table->string('user_title'); // varchar(255) for user_title
            $table->text('user_image'); // varchar(255) for user_image
            $table->string('company_name'); // varchar(255) for company_name
            $table->text('company_image'); // varchar(255) for company_image
            $table->text('testimon'); // text for testimon
            $table->integer('status')->default(0)->comment('0->no ; 1->yes');
            $table->string('created_by_id', 20)->nullable(); // nullable varchar(20) for created_by_id
            $table->string('updated_by_id', 20)->nullable(); // nullable varchar(20) for updated_by_id
            $table->string('deleted_by_id', 20)->nullable(); // nullable varchar(20) for deleted_by_id
            $table->timestamps(0); // Timestamps with no fractional seconds precision
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_testimon');
    }
};
