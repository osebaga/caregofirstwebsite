<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use Illuminate\Http\Request;
class ContactUsController extends Controller {
 public function edit(){ $contact=ContactUs::firstOrCreate([],['title'=>"Your Healthcare Supply Partner .",'is_active'=>true]); return view('admin.contact.edit',compact('contact')); }
 public function update(Request $request){ $contact=ContactUs::firstOrCreate([]); $data=$request->validate(['title'=>'required|string|max:255','description'=>'nullable|string','email'=>'nullable|email|max:190','phone'=>'nullable|string|max:60','whatsapp'=>'nullable|string|max:60','address'=>'nullable|string|max:500','map_url'=>'nullable|url|max:2000','is_active'=>'nullable|boolean']); $data['is_active']=$request->boolean('is_active'); $contact->update($data); return back()->with('success','Contact Us details updated successfully.'); }
}
