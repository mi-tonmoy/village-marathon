<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->string('emergency_name')->nullable()->change();
            $table->string('emergency_phone', 20)->nullable()->change();
        });
    }

    public function down(): void
    {
        // Stay nullable so existing rows without emergency contacts remain valid.
    }
};
