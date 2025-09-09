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
        Schema::create('user_watch_summaries', function (Blueprint $table) {
            $table->id();
             $table->unsignedBigInteger('customer_id') ->nullable();
             $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            $table->integer('total_watch_time')->default(0);
             $table->unsignedBigInteger('last_watched_session_id') ->nullable();
             $table->foreign('last_watched_session_id')->references('id')->on('course_category_detailes')->onDelete('cascade');
           
            $table->dateTime('last_watched_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_watch_summaries');
    }
};
