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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('whatsapp');
            $table->string('email')->nullable();
            $table->string('country');
            $table->string('asnaan_for');
            $table->string('person_name')->nullable();
            $table->string('purpose');
            $table->string('other_purpose')->nullable();
            $table->date('birthday_date')->nullable();
            $table->text('additional_message')->nullable();
            $table->string('photo_path');
            $table->boolean('reveal_name')->default(false);
            $table->boolean('post_instagram')->default(false);
            $table->date('preferred_date')->nullable();
            $table->string('preferred_time')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

