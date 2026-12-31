<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up(): void {
  Schema::create('about_us', function (Blueprint $table) {
   $table->id(); $table->string('title')->default('Your trusted partner in healthcare solutions.');
   $table->string('subtitle')->nullable(); $table->longText('description')->nullable();
   $table->longText('mission')->nullable(); $table->longText('vision')->nullable();
   $table->longText('core_values')->nullable(); $table->string('image')->nullable();
   $table->string('slogan')->default('Quality Medical Supplies For Better Healthcare.'); $table->boolean('is_active')->default(true); $table->timestamps();
  });
  Schema::create('contact_us', function (Blueprint $table) {
   $table->id(); $table->string('title')->default("Your Healthcare Supply Partner .");
   $table->text('description')->nullable(); $table->string('email')->nullable();
   $table->string('phone',60)->nullable(); $table->string('whatsapp',60)->nullable();
   $table->string('address')->nullable(); $table->text('map_url')->nullable();
   $table->boolean('is_active')->default(true); $table->timestamps();
  });
  DB::table('about_us')->insert(['title'=>'Your trusted partner in healthcare solutions.','subtitle'=>'Dependable healthcare solutions. A people-first approach.','description'=>'CAREGOFIRST LIMITED supplies medical equipment, laboratory products, diagnostic reagents, dialysis products, pharmaceuticals and veterinary healthcare supplies to healthcare providers and institutions.','mission'=>'To provide dependable medical and healthcare supplies through responsive service and trusted partnerships.','vision'=>'To be a trusted healthcare supply partner across Tanzania and the East African region.','core_values'=>json_encode(['Quality-minded','Service-focused','Built on trust']),'slogan'=>'Quality Medical Supplies For Better Healthcare.','is_active'=>1,'created_at'=>now(),'updated_at'=>now()]);
  DB::table('contact_us')->insert(['title'=>"Your Healthcare Supply Partner .",'description'=>'Whether you need product information or support with a requirement, our team is ready to hear from you.','email'=>'','phone'=>'','whatsapp'=>'','address'=>'Kitunda, Ilala, Dar es Salaam, Tanzania','map_url'=>'','is_active'=>1,'created_at'=>now(),'updated_at'=>now()]);
 }
 public function down(): void { Schema::dropIfExists('contact_us'); Schema::dropIfExists('about_us'); }
};
