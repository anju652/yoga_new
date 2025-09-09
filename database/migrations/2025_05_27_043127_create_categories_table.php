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
        Schema::create('categories', function (Blueprint $table) {
             $table->id();
             $table->string('code',50)->unique();
             $table->string('name',100)->nullable();
             $table->text('description',500)->nullable();
             $table->string('imageurl',500)->nullable();
             $table->boolean('active')->default(true)->nullable();
             $table->unsignedBigInteger('created_id') ->nullable();
             $table->foreign('created_id')->references('id')->on('users')->onDelete('cascade');
             $table->unsignedBigInteger('updated_id') ->nullable();
             $table->foreign('updated_id')->references('id')->on('users')->onDelete('cascade');
             $table->bigInteger('subcat_id')->unsigned()->nullable();
             $table->foreign('subcat_id')->references('id')->on('categories');
            
             $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
