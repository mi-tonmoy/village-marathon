<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropUnique('registrations_phone_unique');
            $table->dropUnique('registrations_email_unique');
            $table->unique(['phone', 'event_year']);
            $table->unique(['email', 'event_year']);
            $table->index('event_year');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropUnique(['phone', 'event_year']);
            $table->dropUnique(['email', 'event_year']);
            $table->dropIndex(['event_year']);
            $table->unique('phone');
            $table->unique('email');
        });
    }
};
