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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('first_name',255)->nullable();
            $table->string('last_name',255)->nullable();
            $table->string('image',30)->nullable();
            $table->string('email',80)->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('otp',11)->nullable();
            $table->string('password',80)->nullable();
            $table->timestamp('remember_token')->nullable(); 
            $table->string('address',250)->nullable();
            $table->string('country',50)->nullable();
            $table->string('city',50)->nullable();
            $table->string('zip',20)->nullable();
            $table->string('house_no',50)->nullable();
            $table->string('apartment_no',50)->nullable();
            $table->string('cm_firebase_token',191)->nullable();
            $table->tinyInteger('is_active')->default(1)->nullable();
            $table->string('login_medium',191)->nullable();
            $table->string('social_id',191)->nullable();
            $table->tinyInteger('is_phone_verified')->default(1)->nullable();
            $table->string('temporary_token',191)->nullable();
            $table->tinyInteger('is_email_verified')->default(1)->nullable();
            $table->tinyInteger('login_hit_count')->default(4)->nullable();
            $table->tinyInteger('is_temp_blocked')->default(1)->nullable();
            $table->timestamp('temp_block_time')->nullable();
            $table->string('app_language',191)->default('en')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
