<?php
namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\AboutUs;
use App\Models\ContactUs;
use App\Models\Product;
use App\Models\NewsArticle;
use App\Models\Slider;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'products' => Product::where('is_active', true)->latest()->take(3)->get(),
            'articles' => NewsArticle::where('is_published', true)->latest('published_at')->take(3)->get(),
            'sliders' => Slider::where('is_active', true)->orderBy('sort_order')->get(),
            'categories' => ProductCategory::where('is_active', true)->orderBy('name')->take(6)->get(),
        ]);
    }

    public function about() { $about = AboutUs::where('is_active', true)->latest('id')->first(); return view('pages.about', compact('about')); }

    public function products(Request $request)
    {
        $query = Product::query()
            ->with('productCategory')
            ->where('is_active', true);

        if ($request->filled('category')) {
            $query->whereHas('productCategory', function ($categoryQuery) use ($request) {
                $categoryQuery->where('slug', (string) $request->input('category'));
            });
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where(function ($productQuery) use ($term) {
                $productQuery->where('name', 'like', '%'.$term.'%')
                    ->orWhere('summary', 'like', '%'.$term.'%')
                    ->orWhere('description', 'like', '%'.$term.'%');
            });
        }

        return view('pages.products', [
            'products' => $query->latest()->paginate(9)->withQueryString(),
            'categories' => ProductCategory::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function product(string $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();
        return view('pages.product', compact('product'));
    }

    public function news()
    {
        return view('pages.news', ['articles' => NewsArticle::where('is_published', true)->latest('published_at')->paginate(9)]);
    }

    public function article(string $slug)
    {
        $article = NewsArticle::where('slug', $slug)->where('is_published', true)->firstOrFail();
        return view('pages.article', compact('article'));
    }


    public function brands()
    {
        return view('pages.brands');
    }

    public function industries()
    {
        return view('pages.industries');
    }

    public function procurement()
    {
        return view('pages.procurement');
    }

    public function contact() { $contact = ContactUs::where('is_active', true)->latest('id')->first(); return view('pages.contact', compact('contact')); }

    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);
        ContactMessage::create($validated);
        return back()->with('success', 'Thank you. Your message has been received and our team will contact you soon.');
    }
}
