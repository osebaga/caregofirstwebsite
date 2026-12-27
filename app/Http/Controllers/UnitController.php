<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::withCount('products')->orderBy('name')->get();
        return view('units.index', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:units,name'],
            'short_name' => ['required', 'string', 'max:10', 'unique:units,short_name'],
        ]);

        Unit::create([
            'name' => $request->name,
            'short_name' => strtoupper($request->short_name),
        ]);

        return redirect()->back()->with('success', 'Kipimo kimesajiliwa kikamilifu!');
    }

    public function destroy($id)
    {
        $unit = Unit::findOrFail($id);

        if ($unit->products()->count() > 0) {
            return redirect()->back()->with('error', 'Huwezi kufuta kipimo hiki kwa sababu kina bidhaa zilizounganishwa nacho.');
        }

        $unit->delete();
        return redirect()->back()->with('success', 'Kipimo kimefutwa kufanikiwa.');
    }

    public function quickStore(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:units,name'],
            'short_name' => ['required', 'string', 'max:10', 'unique:units,short_name'],
        ]);

        $unit = Unit::create([
            'name' => $request->name,
            'short_name' => strtoupper($request->short_name),
        ]);

        return response()->json([
            'success' => true,
            'data' => $unit,
            'message' => 'Kipimo kimesajiliwa kikamilifu!'
        ]);
    }
}
