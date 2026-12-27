<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('quote_request_items') || !Schema::hasColumn('quote_request_items', 'product_id')) return;
        Schema::table('quote_request_items', function (Blueprint $table) {
            try { $table->dropForeign(['product_id']); } catch (Throwable $e) { /* fresh or previously adjusted schema */ }
        });
        // Existing quote snapshots keep their product_name; clear old catalogue IDs
        // before changing the foreign key to the ERP inventory products table.
        DB::table('quote_request_items')->update(['product_id' => null]);
        Schema::table('quote_request_items', function (Blueprint $table) {
            $table->foreign('product_id')->references('id')->on('products')->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('quote_request_items')) return;
        Schema::table('quote_request_items', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->foreign('product_id')->references('id')->on('website_products')->nullOnDelete();
        });
    }
};
