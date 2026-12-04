<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_code')->unique();
            $table->string('full_name');
            $table->string('phone', 20)->unique();
            $table->string('email')->unique();
            $table->enum('gender', ['male', 'female', 'other']);
            $table->date('dob');
            $table->string('nid')->nullable();
            $table->text('address');
            $table->string('emergency_name');
            $table->string('emergency_phone', 20);
            $table->foreignId('race_category_id')->constrained('race_categories');
            $table->enum('tshirt_size', ['S', 'M', 'L', 'XL', 'XXL']);
            $table->unsignedInteger('amount')->default(0);
            $table->string('bkash_sender_number', 20);
            $table->string('bkash_trx_id')->unique();
            $table->string('payment_screenshot_path')->nullable();
            $table->enum('payment_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('payment_note')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->char('bib_number', 5)->unique()->nullable();
            $table->timestamp('bib_sent_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('checked_in_at')->nullable();
            $table->boolean('consent')->default(false);
            $table->unsignedSmallInteger('event_year')->default(2027);
            $table->timestamps();
            $table->softDeletes();

            $table->index('payment_status');
            $table->index('race_category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
