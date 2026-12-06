<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news_posts', function (Blueprint $table) {
            if (! Schema::hasColumn('news_posts', 'author_name')) {
                $table->string('author_name', 120)->nullable()->after('category');
            }

            if (! Schema::hasColumn('news_posts', 'views_count')) {
                $table->unsignedInteger('views_count')->default(0)->after('published_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('news_posts', function (Blueprint $table) {
            $columns = array_filter([
                Schema::hasColumn('news_posts', 'author_name') ? 'author_name' : null,
                Schema::hasColumn('news_posts', 'views_count') ? 'views_count' : null,
            ]);

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
