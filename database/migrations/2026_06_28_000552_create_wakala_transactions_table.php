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
       // 2. Jedwali la Miamala ya Uwakala
        Schema::create('wakala_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('wakala_providers')->onDelete('cascade');
            $table->string('transaction_id')->unique(); // Namba ya muamala (mfano: SRE4556GH7)
            $table->enum('transaction_type', ['deposit', 'withdraw', 'float_topup','cash_topup']); // Aina ya muamala
            $table->string('float_provider')->nullable(); // Provider wa float (mfano: M-Pesa, Airtel Money Shop)
            $table->decimal('amount', 15, 2); // Kiasi kilichohusika
            $table->decimal('expected_commission', 10, 2)->default(0.00); // Kamisheni inayotarajiwa
            $table->text('description')->nullable(); // Maelezo ya ziada
            $table->foreignId('user_id')->nullable()->constrained('users'); // Aliyefanya muamala (Cashier/Admin)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wakala_transactions');
    }
};
