<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
        public function index() {
        $suppliers = Supplier::all();
        return view('suppliers.index', compact('suppliers'));
    }

    public function store(Request $request) {

        $request->validate(['phone' => 'required|unique:suppliers,phone']);
        Supplier::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address

        ]);
        return redirect()->back()->with('message', 'Data saved!');
    }

    public function update(Request $request, Supplier $Supplier) {
        $request->validate(['phone' => 'required|unique:suppliers,phone,' . $Supplier->id]);
        $Supplier->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address
        ]);
        return redirect()->back()->with('message', 'Data Updated!');
    }

    public function destroy(Supplier $Supplier) {
        $Supplier->delete();
        return redirect()->back()->with('message', 'Data Deleted!');
    }

}
