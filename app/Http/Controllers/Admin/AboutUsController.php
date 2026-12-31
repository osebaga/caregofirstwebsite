<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use Illuminate\Http\Request;
class AboutUsController extends Controller {
 public function edit(){ $about=AboutUs::firstOrCreate([],['title'=>'Supporting the people who care for people.','slogan'=>'Quality Medical Supplies For Better Healthcare.','is_active'=>true]); return view('admin.about.edit',compact('about')); }
 public function update(Request $request){ $about=AboutUs::firstOrCreate([]); $data=$request->validate(['title'=>'required|string|max:255','subtitle'=>'nullable|string|max:255','description'=>'nullable|string','mission'=>'nullable|string','vision'=>'nullable|string','core_values'=>'nullable|string','slogan'=>'required|string|max:255','is_active'=>'nullable|boolean','image'=>'nullable|image|max:4096']); if($request->hasFile('image')) $data['image']=$request->file('image')->store('about','public'); $data['is_active']=$request->boolean('is_active'); $about->update($data); return back()->with('success','About Us content updated successfully.'); }
}
