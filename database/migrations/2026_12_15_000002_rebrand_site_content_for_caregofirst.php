<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('site_settings')->where('key', 'site_name')->update(['value' => 'CAREGOFIRST LIMITED', 'updated_at' => now()]);
        DB::table('site_settings')->where('key', 'tagline')->update(['value' => 'Quality Medical Supplies For Better Healthcare. Medical equipment, laboratory products and healthcare supplies.', 'updated_at' => now()]);
        DB::table('site_settings')->where('key', 'address')->where(function ($q) {
            $q->whereNull('value')->orWhere('value', '');
        })->update(['value' => 'Kitunda, Ilala, Dar es Salaam, Tanzania', 'updated_at' => now()]);

        // Remove only the sample contact values shipped with the old starter site.
        DB::table('site_settings')->where('key', 'email')->where('value', 'contact@carewav.com')->update(['value' => '', 'updated_at' => now()]);
        DB::table('site_settings')->where('key', 'phone')->where('value', '+966 54 390 5432')->update(['value' => '', 'updated_at' => now()]);
        DB::table('site_settings')->where('key', 'whatsapp')->where('value', '966543905432')->update(['value' => '', 'updated_at' => now()]);

        DB::table('about_us')->where('description', 'like', '%CareWave%')->update([
            'title' => 'Your trusted partner in healthcare solutions.',
            'subtitle' => 'Medical equipment, laboratory products and healthcare supplies.',
            'description' => 'CAREGOFIRST LIMITED supplies medical equipment, laboratory products, diagnostic reagents, dialysis products, pharmaceuticals and veterinary healthcare supplies to hospitals, healthcare institutions, laboratories, clinics, NGOs, research institutions and veterinary facilities across Tanzania and the East African market.',
            'mission' => 'To provide dependable medical and healthcare supplies through responsive service and trusted partnerships.',
            'vision' => 'To be a trusted healthcare supply partner across Tanzania and the East African region.',
            'slogan' => 'Quality Medical Supplies For Better Healthcare.',
            'updated_at' => now(),
        ]);

        DB::table('contact_us')->where('title', "Your Healthcare Supply Partner .")->update([
            'description' => 'Contact CAREGOFIRST LIMITED for medical equipment, laboratory products, diagnostic reagents and healthcare supply enquiries.',
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        // No automatic rollback: preserve any company content edited after deployment.
    }
};
