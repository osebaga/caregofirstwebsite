<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\AboutUs;
use App\Models\ContactUs;
use App\Models\Product;
use App\Models\NewsArticle;
use App\Models\Slider;
use App\Models\Category;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function home()
    {
        return view('website.pages.home', [
            'products' => Product::where('is_website_visible', true)->latest()->take(3)->get(),
            'articles' => NewsArticle::where('is_published', true)->latest('published_at')->take(3)->get(),
            'sliders' => Slider::where('is_active', true)->orderBy('sort_order')->get(),
            'categories' => Category::query()->orderBy('name')->take(6)->get(),
        ]);
    }

    public function about()
    {
        $about = AboutUs::where('is_active', true)->latest('id')->first();
        return view('website.pages.about', compact('about'));
    }

    public function products(Request $request)
    {
        $query = Product::query()
            ->with('category')
            ->where('is_website_visible', true);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($categoryQuery) use ($request) {
                $categoryQuery->where('slug', (string) $request->input('category'));
            });
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where(function ($productQuery) use ($term) {
                $productQuery->where('name', 'like', '%' . $term . '%')
                    ->orWhere('summary', 'like', '%' . $term . '%')
                    ->orWhere('description', 'like', '%' . $term . '%');
            });
        }

        return view('website.pages.products', [
            'products' => $query->latest()->paginate(9)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function product(string $slug)
    {
        $product = Product::where('slug', $slug)->where('is_website_visible', true)->firstOrFail();
        return view('website.pages.product', compact('product'));
    }

    public function news()
    {
        return view('website.pages.news', ['articles' => NewsArticle::where('is_published', true)->latest('published_at')->paginate(9)]);
    }

    public function article(string $slug)
    {
        $article = NewsArticle::where('slug', $slug)->where('is_published', true)->firstOrFail();
        return view('website.pages.article', compact('article'));
    }


    public function brands()
    {
        return view('website.pages.brands');
    }

    public function industries()
    {
        return view('website.pages.industries');
    }

    public function procurement()
    {
        return view('website.pages.procurement');
    }

    public function contact()
    {
        $contact = ContactUs::where('is_active', true)->latest('id')->first();
        return view('website.pages.contact', compact('contact'));
    }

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
