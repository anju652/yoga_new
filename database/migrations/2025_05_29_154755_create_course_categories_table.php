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
        Schema::create('course_categories', function (Blueprint $table) {
           
             $table->id();
             $table->string('course_name') ->nullable(); 
            $table->text('course_description') ->nullable();
            $table->text('thumbnail') ->nullable(); 
            $table->text('promovideo')->nullable(); 
            $table->string('allowdrip'); 
            $table->integer('sessionno') ->nullable(); 
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('discount')->default(0); 
            $table->decimal('tax', 8, 2)->default(0);
            $table->string('freetrial'); 
            $table->string('enablereview'); 
            $table->text('tags')->nullable(); 
            $table->string('diflevel')->default('Beginner'); 
            $table->foreignId('created_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('updated_id')->constrained('users')->onDelete('cascade');
            
            $table->timestamps();
          
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_categories');
    }
};
