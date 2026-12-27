<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void {Schema::create('sliders',function(Blueprint $t){$t->id();$t->string('title');$t->string('subtitle',500)->nullable();$t->string('button_text')->nullable();$t->string('button_url')->nullable();$t->string('image');$t->unsignedInteger('sort_order')->default(0);$t->boolean('is_active')->default(true);$t->timestamps();});} public function down():void{Schema::dropIfExists('sliders');} };
