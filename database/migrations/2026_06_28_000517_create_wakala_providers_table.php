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
// 1. Majina ya Mitandao ya Uwakala na Salio la Float
        Schema::create('wakala_providers', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // M-Pesa, Tigo Pesa, Airtel Money, n.k.
            $table->string('agent_number')->nullable(); // Namba ya Wakala / Till Number
            $table->decimal('current_float', 15, 2)->default(0.00); // Mtaji wa sasa uliopo
            $table->decimal('current_cash', 15, 2)->default(0.00); // Pesa taslimu iliyopo mikononi kwa huduma hii
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wakala_providers');
    }
};
