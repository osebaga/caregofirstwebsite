<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage; // Imeongezwa kwa ajili ya kufuta picha za zamani

class ProductController extends Controller
{
    public function index()
    {
        // Imeongezwa .with() ili kupunguza SQL queries (Eager Loading)
        $brands = Brand::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();
        // $products = Product::with(['category', 'brands', 'unit'])->latest()->get();
        $products = Product::with(['brands', 'category', 'unit'])->latest()->paginate(10);
        $categories = Category::all();
        return view('products.index', compact('products', 'categories', 'brands', 'units'));
    }

    // public function store(Request $request)
    // {
    //     // 1. Ukaguzi wa data (Validation) ikiwemo picha
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'category_id' => 'required',
    //         'selling_price' => 'required|numeric',
    //         'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    // 'summary' => 'nullable|string|max:500', 'description' => 'nullable|string', 'is_website_visible' => 'nullable|boolean', // Max 2MB
    //     ]);

    //     $sku = 'SKU-' . str_pad((Product::max('id') ?? 0) + 1, 5, '0', STR_PAD_LEFT);
    //     $barcode = rand(100000000000, 999999999999);

    //     // 2. Kushughulikia Upakiaji wa Picha
    //     $imageName = null;
    //     if ($request->hasFile('image')) {
    //         $image = $request->file('image');

    //         // Tunatengeneza jina la kipekee (Mfano: 1718912345.jpg)
    //         $imageName = time() . '.' . $image->getClientOriginalExtension();
    //         // Inahifadhi picha kwenye folda ya: public/uploads/products/

    //         $image->move(public_path('uploads/products'), $imageName);
    //     }

    //     // 3. Kuhifadhi kwenye Database
    //     Product::create([
    //         'category_id' => $request->category_id,
    //         'brand_id' => $request->brand_id, // Imeongezwa
    //         'unit_id' => $request->unit_id,   // Imeongezwa
    //         'name' => $request->name,
    //         'sku' => $sku,
    //         'barcode' => $barcode,
    //         'selling_price' => $request->selling_price,
    //         'reorder_level' => $request->reorder_level ?? 5,
    //         'image' => $imageName, // Jina la picha linahifadhiwa hapa
    //     ]);

    //     return redirect()->route('inventory.products.index')->with('success', 'Product registered successfully!');
    // }

    public function store(Request $request)
{
    // 1. Ukaguzi wa data (Validation) - Hakikisha brand_ids imekaguliwa kama array
    $request->validate([
        'name' => 'required|string|max:255',
        'category_id' => 'required',
        'selling_price' => 'required|numeric',
        'brand_ids' => 'nullable|array', // Imerekebishwa kuwa array (brand_ids)
        'brand_ids.*' => 'exists:brands,id', // Kagua kama kila ID ipo kwenye DB
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        'summary' => 'nullable|string|max:500', 'description' => 'nullable|string', 'is_website_visible' => 'nullable|boolean', // Max 2MB
    ]);

    $sku = 'SKU-' . str_pad((Product::max('id') ?? 0) + 1, 5, '0', STR_PAD_LEFT);
    $barcode = rand(100000000000, 999999999999);

    // 2. Kushughulikia Upakiaji wa Picha
    $imageName = null;
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('uploads/products'), $imageName);
    }

    // 3. Kuhifadhi Bidhaa Kwenye Database (Tunaiweka kwenye variable $product)
    $slugBase = \Illuminate\Support\Str::slug($request->name);
    $slug = $slugBase; $suffix = 2;
    while (Product::where('slug', $slug)->exists()) $slug = $slugBase.'-'.$suffix++;
    $product = Product::create([
        'category_id' => $request->category_id,
        'unit_id' => $request->unit_id,
        'name' => $request->name,
        'sku' => $sku,
        'barcode' => $barcode,
        'selling_price' => $request->selling_price,
        'reorder_level' => $request->reorder_level ?? 5,
        'image' => $imageName,
        'slug' => $slug,
        'summary' => $request->summary,
        'description' => $request->description,
        'is_website_visible' => $request->boolean('is_website_visible'),
    ]);

    // 4. JAZA PIVOT TABLE (brand_product)
    // Kama mtumiaji amechagua brand, tunaziunganisha na bidhaa hii mpya
    if ($request->has('brand_ids')) {
        $product->brands()->attach($request->brand_ids);
    }

    return redirect()->route('inventory.products.index')->with('success', 'Product registered successfully!');
}

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required',
            'selling_price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'brand_ids' => 'nullable|array', 'brand_ids.*' => 'exists:brands,id',
            'summary' => 'nullable|string|max:500', 'description' => 'nullable|string', 'is_website_visible' => 'nullable|boolean',
        ]);

        // Accept only inventory and website catalogue fields.
        $data = $request->only(['name','category_id','selling_price','reorder_level','unit_id','summary','description']);
        $data['is_website_visible'] = $request->boolean('is_website_visible');
        if ($request->filled('name')) { $base = \Illuminate\Support\Str::slug($request->name); $slug = $base; $n = 2; while (Product::where('slug',$slug)->where('id','!=',$product->id)->exists()) $slug = $base.'-'.$n++; $data['slug'] = $slug; }

        // Kushughulikia kama picha mpya imewekwa
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/products'), $imageName);

            // Futa picha ya zamani kwenye seva kama ipo ili isijaze storage
            if ($product->image && file_exists(public_path('uploads/products/' . $product->image))) {
                @unlink(public_path('uploads/products/' . $product->image));
            }

            // Weka jina la picha mpya kwenye array ya data
            $data['image'] = $imageName;
        }

        $product->update($data);
        $product->brands()->sync($request->input('brand_ids', []));
        
        return redirect()->route('inventory.products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Futa faili la picha kutoka kwenye seva kabla ya kufuta bidhaa yenyewe
        if ($product->image && file_exists(public_path('uploads/products/' . $product->image))) {
            @unlink(public_path('uploads/products/' . $product->image));
        }

        $product->delete();
        return back()->with('success', 'Product deleted successfully!');
    }

    public function delete($id)
    {
        try {
            $product = Product::find($id);
            if ($product) {
                // Futa picha pia kwenye njia ya AJAX
                if ($product->image && file_exists(public_path('uploads/products/' . $product->image))) {
                    @unlink(public_path('uploads/products/' . $product->image));
                }

                $product->delete();
                return response()->json(['message' => 'Product Deleted Successfully!!']);
            } else {
                return response()->json(['message' => 'No data found'], 404);
            }
        } catch (\Throwable $e) {
            Log::error("Failed: " . $e->getMessage());
            return response()->json(['message' => 'Error deleting record: ' . $e->getMessage()], 500);
        }
    }
}
