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
        Schema::table('course_enrolls', function (Blueprint $table) {
            $table->string('order_id')->unique()->nullable();
            $table->bigInteger('invoice_id')->nullable();
            $table->date('order_date')->nullable();
            $table->string('remarks')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_enrolls', function (Blueprint $table) {
             $table->dropColumn(['order_id','invoice_id', 'order_date','remarks']);
        });
    }
};
