<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_create_session_watch_logs_table.php

public function up(): void
{
    Schema::create('session_watch_logs', function (Blueprint $table) {
        $table->id();
       $table->unsignedBigInteger('customer_id') ->nullable();
       $table->unsignedBigInteger('course_id') ->nullable();
         $table->unsignedBigInteger('session_id') ->nullable();
       $table->foreign('course_id')->references('id')->on('course_categories')->onDelete('cascade');
        $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
        $table->foreign('session_id')->references('id')->on('course_category_detailes')->onDelete('cascade');
        $table->integer('watch_time') ->nullable();
        $table->dateTime('watched_at') ->nullable();
        $table->boolean('is_completed')->default(false);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('session_watch_logs');
    }
};
