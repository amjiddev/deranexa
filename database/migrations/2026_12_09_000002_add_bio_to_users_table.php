<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add an author-bio field for users.
 *
 * Blog posts are authored by users (blogs.author_id -> users.id), but the
 * users table had no bio column, so the blog "About the Author" box could
 * only render a fixed template sentence. With this column, the bio is
 * editable from Admin > Users > Edit and shown on blog posts via
 * Blog::getAuthorBio().
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users') || Schema::hasColumn('users', 'bio')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->text('bio')->nullable();
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'bio')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('bio');
            });
        }
    }
};
