<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index() {
        $customers = Customer::all();
        return view('customers.index', compact('customers'));
    }

    public function store(Request $request) {

        $request->validate(['phone' => 'required|unique:customers,phone']);
        Customer::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address

        ]);
        return redirect()->back()->with('message', 'Data saved!');
    }

    public function update(Request $request, Customer $customer) {
        $request->validate(['phone' => 'required|unique:customers,phone,' . $customer->id]);
        $customer->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address
        ]);
        return redirect()->back()->with('message', 'Data Updated!');
    }

    public function destroy(Customer $customer) {
        $customer->delete();
        return redirect()->back()->with('message', 'Data Deleted!');
    }
}

