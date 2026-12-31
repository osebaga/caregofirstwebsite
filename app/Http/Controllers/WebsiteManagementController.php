<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use App\Models\ContactUs;
use App\Models\SiteSetting;
use App\Models\NewsArticle;
use App\Models\Slider;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class WebsiteManagementController extends Controller
{
    public function index()
    {
        return view('website.index', [
            'about' => AboutUs::latest('id')->first(),
            'contact' => ContactUs::latest('id')->first(),
            'visibleProducts' => \App\Models\Product::where('is_website_visible', true)->count(),
            'totalProducts' => \App\Models\Product::count(),
        ]);
    }

    public function about()
    {
        $about = AboutUs::firstOrCreate([], ['title' => 'Your trusted partner in healthcare solutions.', 'slogan' => 'Quality Medical Supplies For Better Healthcare.', 'is_active' => true]);
        return view('website.about', compact('about'));
    }

    public function updateAbout(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'core_values' => ['nullable', 'string'],
            'slogan' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);
        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('about', 'public');
        $data['is_active'] = $request->boolean('is_active');
        AboutUs::updateOrCreate(['id' => AboutUs::min('id') ?: null], $data);
        return back()->with('success', 'About Us content updated.');
    }

    public function contact()
    {
        $contact = ContactUs::firstOrCreate([], ['title' => "Your Healthcare Supply Partner .", 'is_active' => true]);
        return view('website.contact', compact('contact'));
    }

    public function updateContact(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:60'],
            'whatsapp' => ['nullable', 'string', 'max:60'],
            'address' => ['nullable', 'string', 'max:500'],
            'map_url' => ['nullable', 'url', 'max:2000'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        ContactUs::updateOrCreate(['id' => ContactUs::min('id') ?: null], $data);
        return back()->with('success', 'Contact details updated.');
    }

    public function settings()
    {
        $settings = SiteSetting::pluck('value', 'key')->all();
        return view('website.settings', compact('settings'));
    }

    // public function updateSettings(Request $request)
    // {
    //     // dd($request->all());
    //     $data = $request->validate([
    //         'site_name' => ['nullable', 'string', 'max:180'],
    //         'tagline' => ['nullable', 'string', 'max:255'],
    //         'email' => ['nullable', 'email', 'max:190'],
    //         'phone' => ['nullable', 'string', 'max:60'],
    //         'whatsapp' => ['nullable', 'string', 'max:60'],
    //         'address' => ['nullable', 'string', 'max:500'],
    //         'facebook' => ['nullable', 'url', 'max:500'],
    //         'instagram' => ['nullable', 'url', 'max:500'],
    //         'linkedin' => ['nullable', 'url', 'max:500'],
    //         'footer_text' => ['nullable', 'string', 'max:1000'],
    //         'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',

    //     ]);
    //     foreach ($data as $key => $value)
    //         SiteSetting::updateOrCreate(['key' => $key], ['value' => $value, 'type' => 'text']);
    //     // if ($request->hasFile('logo')) {
    //     //     $request->validate(['logo' => ['image', 'max:4096']]);
    //     //     SiteSetting::updateOrCreate(['key' => 'logo'], ['value' => $request->file('logo')->store('site', 'public'), 'type' => 'image']);
    //     // }


    // $imageName = null;
    // if ($request->hasFile('logo')) {
    //     $image = $request->file('logo');
    //     // $request->validate(['logo' => ['image', 'max:4096']]);
    //     SiteSetting::updateOrCreate(['key' => 'logo'], 
    //     ['value' => $request->file('logo')->store('site', 'public'), 'type' => 'image']);
        
    //     $imageName = time() . '.' . $image->getClientOriginalExtension();
    //     $image->move(public_path('uploads/system'), $imageName);
    // }


    //     return back()->with('success', 'Website settings updated.');
    // }




public function updateSettings(Request $request)
{
    $data = $request->validate([
        'site_name'   => ['nullable', 'string', 'max:180'],
        'tagline'     => ['nullable', 'string', 'max:255'],
        'email'       => ['nullable', 'email', 'max:190'],
        'phone'       => ['nullable', 'string', 'max:60'],
        'whatsapp'    => ['nullable', 'string', 'max:60'],
        'address'     => ['nullable', 'string', 'max:500'],
        'facebook'    => ['nullable', 'url', 'max:500'],
        'instagram'   => ['nullable', 'url', 'max:500'],
        'linkedin'    => ['nullable', 'url', 'max:500'],
        'footer_text' => ['nullable', 'string', 'max:1000'],
        'logo'        => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:4096'],
    ]);

    // Save text settings
    foreach ($data as $key => $value) {

        // Skip logo because it is an uploaded file
        if ($key === 'logo') {
            continue;
        }

        SiteSetting::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'type'  => 'text',
            ]
        );
    }

    // Handle logo upload
    if ($request->hasFile('logo')) {

        $image = $request->file('logo');

        // Get previous logo
        $oldLogo = SiteSetting::where('key', 'logo')->value('value');

        // Store new logo
        $imagePath = $image->store('site', 'public');

        // Update database
        SiteSetting::updateOrCreate(
            ['key' => 'logo'],
            [
                'value' => $imagePath,
                'type'  => 'image',
            ]
        );

        // Delete previous logo
        if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
            Storage::disk('public')->delete($oldLogo);
        }
    }

    return redirect()->back()->with(
        'success',
        'Website settings updated successfully.'
    );
}

    public function newsIndex()
    {
        return view('website.news.index', ['items' => NewsArticle::latest()->paginate(15)]);
    }
    public function newsCreate()
    {
        return view('website.news.form', ['item' => new NewsArticle()]);
    }
    public function newsStore(Request $request)
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:190'], 'excerpt' => ['nullable', 'string', 'max:500'], 'body' => ['required', 'string'], 'image' => ['nullable', 'image', 'max:5120'], 'published_at' => ['nullable', 'date']]);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['is_published'] = $request->boolean('is_published');
        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('news', 'public');
        NewsArticle::create($data);
        return redirect()->route('website.news.index')->with('success', 'News article created.');
    }
    public function newsEdit(NewsArticle $article)
    {
        return view('website.news.form', ['item' => $article]);
    }
    public function newsUpdate(Request $request, NewsArticle $article)
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:190'], 'excerpt' => ['nullable', 'string', 'max:500'], 'body' => ['required', 'string'], 'image' => ['nullable', 'image', 'max:5120'], 'published_at' => ['nullable', 'date']]);
        $data['slug'] = $this->uniqueSlug($data['title'], $article->id);
        $data['is_published'] = $request->boolean('is_published');
        if ($request->hasFile('image')) {
            if ($article->image) Storage::disk('public')->delete($article->image);
            $data['image'] = $request->file('image')->store('news', 'public');
        }
        $article->update($data);
        return redirect()->route('website.news.index')->with('success', 'News article updated.');
    }
    public function newsDestroy(NewsArticle $article)
    {
        if ($article->image) Storage::disk('public')->delete($article->image);
        $article->delete();
        return back()->with('success', 'News article deleted.');
    }

    public function slidersIndex()
    {
        return view('website.sliders.index', ['items' => Slider::orderBy('sort_order')->paginate(15)]);
    }
    public function sliderCreate()
    {
        return view('website.sliders.form', ['item' => new Slider()]);
    }
    public function sliderStore(Request $request)
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:190'], 'subtitle' => ['nullable', 'string', 'max:500'], 'button_text' => ['nullable', 'string', 'max:80'], 'button_url' => ['nullable', 'string', 'max:255'], 'sort_order' => ['nullable', 'integer', 'min:0'], 'image' => ['required', 'image', 'max:5120']]);
        $data['is_active'] = $request->boolean('is_active');
        $data['image'] = $request->file('image')->store('sliders', 'public');
        Slider::create($data);
        return redirect()->route('website.sliders.index')->with('success', 'Homepage slide created.');
    }
    public function sliderEdit(Slider $slider)
    {
        return view('website.sliders.form', ['item' => $slider]);
    }
    public function sliderUpdate(Request $request, Slider $slider)
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:190'], 'subtitle' => ['nullable', 'string', 'max:500'], 'button_text' => ['nullable', 'string', 'max:80'], 'button_url' => ['nullable', 'string', 'max:255'], 'sort_order' => ['nullable', 'integer', 'min:0'], 'image' => ['nullable', 'image', 'max:5120']]);
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('image')) {
            if ($slider->image) Storage::disk('public')->delete($slider->image);
            $data['image'] = $request->file('image')->store('sliders', 'public');
        }
        $slider->update($data);
        return redirect()->route('website.sliders.index')->with('success', 'Homepage slide updated.');
    }
    public function sliderDestroy(Slider $slider)
    {
        if ($slider->image) Storage::disk('public')->delete($slider->image);
        $slider->delete();
        return back()->with('success', 'Homepage slide deleted.');
    }
    private function uniqueSlug(string $title, ?int $ignore = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $n = 2;
        while (NewsArticle::where('slug', $slug)->when($ignore, fn($q) => $q->where('id', '!=', $ignore))->exists()) $slug = $base . '-' . $n++;
        return $slug;
    }
}
