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
        Schema::create('payment_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade'); // Assuming customers table
            $table->foreignId('course_id')->nullable()->constrained('course_categories')->onDelete('set null'); // optional if linked to a course

            $table->enum('payment_type', ['cash', 'card', 'upi', 'other'])->nullable();
            $table->json('payment_response')->nullable();
            $table->string('transactionno')->nullable();
            $table->date('paymentdate')->nullable();
            $table->enum('status', ['success', 'fail', 'pending'])->default('success');
            $table->decimal('amount', 10, 2)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_details');
    }
};
