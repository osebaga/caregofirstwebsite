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
Schema::create('stock_movements', function (Blueprint $table) {
    $table->id();

    // Bidhaa husika (Ikifutwa, miamala inafutwa pia - au weka restrict kuzuia isifutwe)
    $table->foreignId('product_id')->constrained()->onDelete('cascade');

    //(Nullable): Kama muamala ni IN (Manunuzi), unaweza kutaka kuhifadhi ni Supplier yupi kaleta mzigo huo.
    $table->foreignId('supplier_id')->nullable()->constrained()->onDelete('set null');

    //(Nullable): Kama muamala ni OUT (Mauzo), unaweza kutaka kujua ni mteja yupi kachukua mzigo huo (mfano mauzo ya jumla).
    $table->foreignId('customer_id')->nullable()->constrained()->onDelete('set null');

    // Ghala la Chanzo (Source Warehouse / Ghala lililohusika)
    $table->foreignId('warehouse_id')->constrained()->onDelete('cascade');

    // GHALA LINALOPOKEA - Hii ilikuwa inakosekana!
    // Tunaiweka ->nullable() kwa sababu miamala ya IN na OUT haihitaji ghala la pili.
    $table->foreignId('to_warehouse_id')->nullable()->constrained('warehouses')->onDelete('set null');

    // Mtumiaji aliyerekodi muamala (Audit Trail)
    $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');

    $table->enum('type', ['IN', 'OUT', 'TRANSFER IN', 'TRANSFER OUT','SALE', 'ADJUSTMENT']);
    $table->integer('quantity');
    $table->string('reference_no')->nullable(); // Mfano: STK-IN-000123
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
        Schema::dropIfExists('stock_movements');
    }
};
