<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function index()
    {
        $warehouses = Warehouse::all();
        return view('warehouses.index', compact('warehouses'));
    }

    public function store(Request $request)
    {

        $request->validate(['name' => 'required|unique:warehouses,name']);
        Warehouse::create([
            'name' => $request->name,
            'location' => $request->location
        ]);
        return redirect()->back()->with('message', 'Data saved!');
    }

    public function update(Request $request, Warehouse $Warehouse)
    {
        $request->validate(['name' => 'required|unique:warehouses,name,' . $Warehouse->id]);
        $Warehouse->update([
            'name' => $request->name,
            'location' => $request->location
        ]);
        return redirect()->back()->with('message', 'Data Updated!');
    }

    public function destroy(Warehouse $Warehouse)
    {
        $Warehouse->delete();
        return redirect()->back()->with('message', 'Data Deleted!');
    }
}
