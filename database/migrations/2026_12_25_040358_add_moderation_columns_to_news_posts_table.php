<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news_posts', function (Blueprint $table) {
            $table->string('moderation_status', 20)->default('published')->after('is_published');
            $table->timestamp('deletion_requested_at')->nullable()->after('rejection_reason');
            $table->foreignId('deletion_requested_by')->nullable()->after('deletion_requested_at')
                ->constrained('users')->nullOnDelete();
        });

        // Isi data lama berdasarkan kolom status
        DB::table('news_posts')->update([
            'moderation_status' => DB::raw('status'),
        ]);
    }

    public function down(): void
    {
        Schema::table('news_posts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('deletion_requested_by');
            $table->dropColumn(['moderation_status', 'deletion_requested_at']);
        });
    }
};