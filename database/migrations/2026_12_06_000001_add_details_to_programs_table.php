<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->string('mode', 20)->nullable()->after('category');
            $table->date('event_date')->nullable()->after('original_price');
            $table->string('event_time', 60)->nullable()->after('event_date');
            $table->string('location')->nullable()->after('event_time');
            $table->unsignedInteger('quota')->nullable()->after('location');
            $table->unsignedInteger('registered_count')->default(0)->after('quota');
            $table->json('benefits')->nullable()->after('content');
            $table->boolean('is_registration_open')->default(true)->after('is_featured');
        });
    }

    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->dropColumn([
                'mode',
                'event_date',
                'event_time',
                'location',
                'quota',
                'registered_count',
                'benefits',
                'is_registration_open',
            ]);
        });
    }
};
