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
            $table->date('start_date')->nullable()->after('course_id');
            $table->date('end_date')->nullable()->after('start_date');
            $table->enum('free_or_paid', ['free', 'paid'])->default('paid')->after('end_date');
            $table->date('paid_date')->nullable()->after('free_or_paid');
            $table->unsignedBigInteger('payment_id')->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_enrolls', function (Blueprint $table) {
            $table->dropForeign(['payment_id']);
            $table->dropColumn('payment_id');

            $table->dropColumn(['start_date', 'end_date', 'free_or_paid', 'paid_date']);
        });
    }
};
