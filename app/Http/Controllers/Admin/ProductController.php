<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class ProductController extends Controller {
 public function index(){return view('admin.products.index',['items'=>Product::latest()->paginate(15)]);}
 public function create(){return view('admin.products.form',['item'=>new Product]);}
 public function store(Request $r){$d=$this->data($r);$d['slug']=$this->slug($d['slug']?:$d['name']);$d['is_active']=$r->boolean('is_active');if($r->hasFile('image'))$d['image']=$r->file('image')->store('products','public');Product::create($d);return redirect()->route('admin.products.index')->with('success','Product created.');}
 public function edit(Product $product){return view('admin.products.form',['item'=>$product]);}
 public function update(Request $r,Product $product){$d=$this->data($r);$d['slug']=$this->slug($d['slug']?:$d['name'],$product->id);$d['is_active']=$r->boolean('is_active');if($r->hasFile('image'))$d['image']=$r->file('image')->store('products','public');else unset($d['image']);$product->update($d);return redirect()->route('admin.products.index')->with('success','Product updated.');}
 public function destroy(Product $product){$product->delete();return back()->with('success','Product deleted.');}
 private function data(Request $r){return $r->validate(['category_id'=>'nullable|exists:product_categories,id','name'=>'required|string|max:180','slug'=>'nullable|string|max:200','category'=>'nullable|string|max:120','summary'=>'nullable|string|max:500','description'=>'nullable|string','image'=>'nullable|image|max:4096']);}
 private function slug($v,$ignore=null){$s=Str::slug($v);$b=$s;$i=2;while(Product::where('slug',$s)->when($ignore,fn($q)=>$q->where('id','!=',$ignore))->exists())$s=$b.'-'.$i++;return $s;}
}
