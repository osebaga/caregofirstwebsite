<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
            Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('warehouse_id')->constrained()->onDelete('cascade'); // Ghala mzigo unapoingia
            $table->foreignId('brand_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('quantity');
            $table->decimal('buying_price', 15, 2); // Bei ya kununulia ya wakati huo halisi
            $table->decimal('subtotal', 15, 2); // quantity * buying_price
            $table->string('rsv1')->nullable();
            $table->string('rsv2')->nullable();
            $table->string('rsv3')->nullable();
            $table->string('rsv4')->nullable();
            $table->string('rsv5')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_items');
    }
};
