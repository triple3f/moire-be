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
        Schema::create('master_banners', function (Blueprint $table) {
            $table->id(); // auto-increment, primary key (bigint in PostgreSQL)
            $table->string('name'); // varchar(255)
            $table->text('image'); // varchar(255)
            $table->string('lang'); // varchar(255)
            $table->string('path'); // varchar(255)
            $table->text('description'); // text
            $table->integer('status')->default(0)->comment('0->no ; 1->yes');
            $table->string('created_by_id', 20)->nullable(); // varchar(20), nullable
            $table->string('updated_by_id', 20)->nullable(); // varchar(20), nullable
            $table->string('deleted_by_id', 20)->nullable(); // varchar(20), nullable
            $table->timestamps(0); // created_at and updated_at with precision 0 for timestamp
            $table->string('sort'); // varchar(255)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_banners');
    }
};	