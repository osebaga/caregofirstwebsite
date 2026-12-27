<?php
namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index() {
        $categories = Category::withCount('products')->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request) {

        $request->validate(['name' => 'required|unique:categories,name']);

        Category::create([
            'name' => $request->name,
            'description' => $request->description
        ]);

        return redirect()->back()->with('message', 'Data saved!');
    }

    public function update(Request $request, Category $category) {
        $request->validate(['name' => 'required|unique:categories,name,' . $category->id]);
        $category->update([
            'name' => $request->name,
            'description' => $request->description
        ]);
        return redirect()->back()->with('message', 'Data Updated!');
    }

    public function destroy(Category $category) {
        $category->delete();
        return redirect()->back()->with('message', 'Data Deleted!');
    }
}
