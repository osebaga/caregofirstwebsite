<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('site_settings')->where('key', 'tagline')->update([
            'value' => 'Quality Medical Supplies For Better Healthcare. Dependable healthcare equipment and medical products for better care.',
        ]);
    }

    public function down(): void
    {
        DB::table('site_settings')->where('key', 'tagline')->update([
            'value' => 'Healthcare equipment your team can rely on, every day',
        ]);
    }
};
