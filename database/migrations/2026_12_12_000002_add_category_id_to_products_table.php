<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void {Schema::table('products',function(Blueprint $t){$t->foreignId('category_id')->nullable()->after('id')->constrained('product_categories')->nullOnDelete();});} public function down():void{Schema::table('products',function(Blueprint $t){$t->dropConstrainedForeignId('category_id');});} };
