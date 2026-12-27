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
        Schema::create('purchases', function (Blueprint $table) {
        $table->id();
        $table->string('purchase_no')->unique();
        $table->foreignId('supplier_id')->constrained()->onDelete('cascade');
        $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
        $table->decimal('total_amount', 15, 2)->default(0.00); // Jumla kuu ya fedha ya Ankara
        $table->decimal('discount', 15, 2)->default(0.00);    // Punguzo la jumla
        $table->decimal('tax', 15, 2)->default(0.00);         // Kodi ya jumla (Mfano: VAT)
        $table->decimal('grand_total', 15, 2)->default(0.00); // (Total + Tax) - Discount
        $table->date('purchase_date');
        $table->enum('status', ['DRAFT', 'RECEIVED', 'CANCELLED'])->default('DRAFT');
        $table->text('notes')->nullable();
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
        Schema::dropIfExists('purchases');
    }
};
