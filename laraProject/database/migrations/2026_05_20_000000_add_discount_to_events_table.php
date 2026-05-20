<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->integer('discount_days')->nullable()->after('available_tickets');
            $table->decimal('discount_percentage', 5, 2)->nullable()->after('discount_days');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['discount_days', 'discount_percentage']);
        });
    }
};