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
            $table->foreignId('submitted_by')->nullable()->after('moderation_status')->constrained('users')->nullOnDelete();
            $table->foreignId('reviewed_by')->nullable()->after('submitted_by')->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            $table->text('rejection_reason')->nullable()->after('reviewed_at');
            $table->timestamp('deletion_requested_at')->nullable()->after('rejection_reason');
            $table->foreignId('deletion_requested_by')->nullable()->after('deletion_requested_at')->constrained('users')->nullOnDelete();
        });

        DB::table('news_posts')->orderBy('id')->each(function (object $post): void {
            $moderationStatus = match ($post->status ?? null) {
                'pending' => 'pending',
                'rejected' => 'rejected',
                'draft' => 'draft',
                default => (bool) $post->is_published ? 'published' : 'draft',
            };

            DB::table('news_posts')->where('id', $post->id)->update([
                'moderation_status' => $moderationStatus,
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('news_posts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('submitted_by');
            $table->dropConstrainedForeignId('reviewed_by');
            $table->dropConstrainedForeignId('deletion_requested_by');
            $table->dropColumn([
                'moderation_status',
                'reviewed_at',
                'rejection_reason',
                'deletion_requested_at',
            ]);
        });
    }
};
