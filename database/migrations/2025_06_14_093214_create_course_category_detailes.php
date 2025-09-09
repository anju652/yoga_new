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
    Schema::create('course_category_detailes', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('course_id')->nullable();
        $table->foreign('course_id')->references('id')->on('course_categories')->onDelete('cascade');

        $table->text('mediafile') ->nullable();
        $table->integer('sorting_order')->default(1);
        $table->text('cd_thumbnail') ->nullable();
        $table->string('allowdownload');
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_category_detailes');
    }
};
