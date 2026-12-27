<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 32)->unique();
            $table->string('customer_name', 150);
            $table->string('company_name', 180)->nullable();
            $table->string('email', 190);
            $table->string('phone', 60)->nullable();
            $table->string('country', 100)->default('Tanzania');
            $table->string('city', 120)->nullable();
            $table->text('message')->nullable();
            $table->string('status', 30)->default('pending')->index();
            $table->text('admin_notes')->nullable();
            $table->decimal('quoted_amount', 15, 2)->nullable();
            $table->string('currency', 3)->default('TZS');
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('quote_request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_request_id')->constrained('quote_requests')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('website_products')->nullOnDelete();
            $table->string('product_name', 180);
            $table->unsignedInteger('quantity')->default(1);
            $table->text('requirements')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_request_items');
        Schema::dropIfExists('quote_requests');
    }
};
