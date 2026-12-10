<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * 2026-12-10 SEO bərpası (plan F): bloqun ayrı-ayrı dil versiyalarını indeksdən çıxarmaq üçün.
 * Məs. 'en' və ya 'en,ru' — həmin dil versiyası noindex olur, sitemap-dən və hreflang-dan çıxır.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('blogs', 'noindex_langs')) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->string('noindex_langs', 20)->nullable()->after('noindex');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('blogs', 'noindex_langs')) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->dropColumn('noindex_langs');
            });
        }
    }
};
