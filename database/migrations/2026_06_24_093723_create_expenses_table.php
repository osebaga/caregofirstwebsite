<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('expense_no')->unique(); // Mf: EXP-2026-0001
            $table->foreignId('warehouse_id')->nullable()->constrained()->onDelete('set null');
            $table->string('title'); // Kichwa cha matumizi (Mf: Umeme, Kodi)
            $table->decimal('amount', 15, 2); // Kiasi cha fedha
            $table->date('date'); // Tarehe ya matumizi
            $table->text('note')->nullable(); // Maelezo ya ziada
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
