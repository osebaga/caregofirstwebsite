<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\NewsArticle;
use App\Models\AdminUser;
use App\Models\ProductCategory;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
 public function run(): void
 {
  AdminUser::firstOrCreate(['email'=>'admin@caregofirst.co.tz'], ['name'=>'CAREGOFIRST Website Administrator','password'=>Hash::make('ChangeMe123!'),'is_active'=>true]);
  foreach ([['Medical Equipment','medical-equipment'],['Laboratory Products','laboratory-products'],['Diagnostic Reagents','diagnostic-reagents'],['Dialysis Products','dialysis-products'],['Pharmaceuticals','pharmaceuticals'],['Veterinary Healthcare','veterinary-healthcare']] as [$catName,$catSlug]) ProductCategory::firstOrCreate(['slug'=>$catSlug],['name'=>$catName,'is_active'=>true]);
  foreach ([
   ['Medical Equipment','medical-equipment','Medical Equipment','Medical equipment for hospitals, clinics and healthcare facilities.'],
   ['Laboratory Products','laboratory-products','Laboratory Products','Laboratory equipment and consumables for diagnostic and research laboratories.'],
   ['Diagnostic Reagents','diagnostic-reagents','Diagnostic Reagents','Diagnostic reagents and related laboratory solutions.'],
   ['Dialysis Products','dialysis-products','Dialysis Products','Dialysis products and supplies for renal care services.'],
   ['Pharmaceutical Products','pharmaceutical-products','Pharmaceuticals','Pharmaceutical supplies for approved healthcare procurement requirements.'],
   ['Veterinary Healthcare Supplies','veterinary-healthcare-supplies','Veterinary Healthcare','Healthcare products and supplies for veterinary facilities and animal health services.'],
  ] as [$name,$slug,$category,$summary]) Product::updateOrCreate(['slug'=>$slug], compact('name','slug','category','summary') + ['description'=>$summary, 'is_active'=>true]);

  foreach(['site_name'=>'CAREGOFIRST LIMITED','tagline'=>'Care Comes First. Medical equipment, laboratory products and healthcare supplies.','email'=>'','phone'=>'','whatsapp'=>'','address'=>'Kitunda, Ilala, Dar es Salaam, Tanzania','footer_text'=>'All rights reserved.'] as $key=>$value) SiteSetting::firstOrCreate(['key'=>$key],['value'=>$value,'type'=>'text']);

  NewsArticle::updateOrCreate(['slug'=>'caregofirst-medical-company'], [
   'title'=>'CAREGOFIRST LIMITED','excerpt'=>'Your partner for medical equipment, laboratory products and healthcare supplies.',
   'body'=>'CAREGOFIRST LIMITED supplies medical equipment, laboratory products, diagnostic reagents, dialysis products, pharmaceuticals and veterinary healthcare supplies. We serve hospitals, healthcare institutions, laboratories, clinics, NGOs, research institutions and veterinary facilities across Tanzania and the East African market.',
   'published_at'=>now(),'is_published'=>true
  ]);
 }
}
