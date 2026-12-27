<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $hasSlug = Schema::hasColumn('products', 'slug');
        $hasSummary = Schema::hasColumn('products', 'summary');
        $hasDescription = Schema::hasColumn('products', 'description');
        $hasVisibility = Schema::hasColumn('products', 'is_website_visible');
        Schema::table('products', function (Blueprint $table) use ($hasSlug, $hasSummary, $hasDescription, $hasVisibility) {
            if (!$hasSlug) $table->string('slug')->nullable()->unique();
            if (!$hasSummary) $table->string('summary', 500)->nullable();
            if (!$hasDescription) $table->longText('description')->nullable();
            if (!$hasVisibility) $table->boolean('is_website_visible')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            foreach (['slug', 'summary', 'description', 'is_website_visible'] as $column) {
                if (Schema::hasColumn('products', $column)) $table->dropColumn($column);
            }
        });
    }
};
