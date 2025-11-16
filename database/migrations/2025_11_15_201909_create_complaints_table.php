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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            // $table->uuid()->unique();
            $table->string('title')->nullable();
            $table->enum('type', ['خدمة', 'سلوك', 'بنية تحتية']);
            $table->enum('priority', ['high', 'low', 'medium'])->default('medium');
            $table->enum('status', ['new', 'in_review', 'in_progress', 'awaiting_info', 'resolved', 'rejected', 'closed'])->default('new');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('address_text')->nullable();
            $table->json('internal_notes')->nullable(); // for employee notes
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('locked_by_id')->references('id')->on('users')->onDelete('cascade'); // employee that process the complaint
            $table->dateTime('lock_expires_at')->nullable();
            $table->boolean('is_locked')->nullable();
            $table->foreignId('Agency_id')->references('id')->on('government_agencies')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
