<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::withCount('products')->orderBy('name')->get();
        return view('brands.index', compact('brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:brands,name'],
        ]);

        Brand::create([
            'name' => $request->name
        ]);

        return redirect()->back()->with('success', 'Chapa imesajiliwa kikamilifu!');
    }

    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);

        // Kuzuia kufuta kama chapa ina bidhaa zilizounganishwa nayo
        if ($brand->products()->count() > 0) {
            return redirect()->back()->with('error', 'Huwezi kufuta chapa hii kwa sababu ina bidhaa zilizounganishwa nayo.');
        }

        $brand->delete();
        return redirect()->back()->with('success', 'Chapa imefutwa kufanikiwa.');
    }

    public function quickStore(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:brands,name'],
        ]);

        $brand = Brand::create([
            'name' => $request->name
        ]);

        // Tunarudisha data ya chapa mpya kama JSON
        return response()->json([
            'success' => true,
            'data' => $brand,
            'message' => 'Chapa imesajiliwa kikamilifu!'
        ]);
    }
}
