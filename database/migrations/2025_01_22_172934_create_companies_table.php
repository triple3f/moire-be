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
        Schema::create('companies', function (Blueprint $table) {
            $table->id(); // auto-increment, primary key (bigint in PostgreSQL)
            $table->string('selected_api'); // varchar(255) 
            $table->string('summary'); // varchar(255)
            $table->string('website'); // varchar(255)
            $table->text('address'); // text
            $table->string('account_number')->nullable(); // varchar(255), nullable
            $table->string('name'); // varchar(255)
            $table->string('email'); // varchar(255)
            $table->string('phone'); // varchar(255)
            $table->string('regulator'); // varchar(255)
            $table->string('slug'); // varchar(255)
            $table->text('permission'); // text
            $table->text('history'); // text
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
        Schema::dropIfExists('companies');
    }
};	