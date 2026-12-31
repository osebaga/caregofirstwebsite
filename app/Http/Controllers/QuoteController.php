<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\QuoteRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QuoteController extends Controller
{
    public function index(Request $request)
    {
        $cart = $this->cart($request);
        $products = Product::whereIn('id', array_keys($cart))->where('is_website_visible', true)->get()->keyBy('id');
        return view('website.pages.quotes.cart', compact('cart', 'products'));
    }

    public function add(Request $request, Product $product)
    {
        abort_unless($product->is_website_visible, 404);
        $data = $request->validate(['quantity' => ['nullable', 'integer', 'min:1', 'max:100000']]);
        $cart = $this->cart($request);
        $id = (string) $product->id;
        $cart[$id] = min(100000, ($cart[$id] ?? 0) + (int) ($data['quantity'] ?? 1));
        $request->session()->put('quote_cart', $cart);
        return redirect()->route('quote.cart')->with('success', $product->name.' added to your quotation list.');
    }

    public function update(Request $request)
    {
        $data = $request->validate(['quantities' => ['required', 'array'], 'quantities.*' => ['required', 'integer', 'min:1', 'max:100000']]);
        $validIds = Product::whereIn('id', array_keys($data['quantities']))->where('is_website_visible', true)->pluck('id')->map(fn ($id) => (string) $id)->all();
        $cart = [];
        foreach ($data['quantities'] as $id => $quantity) {
            if (in_array((string) $id, $validIds, true)) $cart[(string) $id] = (int) $quantity;
        }
        $request->session()->put('quote_cart', $cart);
        return back()->with('success', 'Quotation list updated.');
    }

    public function remove(Request $request, Product $product)
    {
        $cart = $this->cart($request);
        unset($cart[(string) $product->id]);
        $request->session()->put('quote_cart', $cart);
        return back()->with('success', 'Product removed from your quotation list.');
    }

    public function checkout(Request $request)
    {
        [$cart, $products] = $this->cartProducts($request);
        if ($products->isEmpty()) return redirect()->route('products')->with('success', 'Choose at least one product before requesting a quotation.');
        return view('website.pages.quotes.checkout', compact('cart', 'products'));
    }

    public function submit(Request $request)
    {
        [$cart, $products] = $this->cartProducts($request);
        if ($products->isEmpty()) return redirect()->route('products')->withErrors(['cart' => 'Your quotation list is empty.']);

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'company_name' => ['nullable', 'string', 'max:180'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:60'],
            'country' => ['required', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:5000'],
            'requirements' => ['nullable', 'array'],
            'requirements.*' => ['nullable', 'string', 'max:1000'],
        ]);

        $quote = DB::transaction(function () use ($data, $cart, $products) {
            $reference = 'CGF-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
            $quote = QuoteRequest::create([
                'reference' => $reference,
                'customer_name' => $data['customer_name'],
                'company_name' => $data['company_name'] ?? null,
                'email' => $data['email'],
                'phone' => $data['phone'],
                'country' => $data['country'],
                'city' => $data['city'] ?? null,
                'message' => $data['message'] ?? null,
                'status' => 'pending',
            ]);
            foreach ($products as $product) {
                $id = (string) $product->id;
                $quote->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $cart[$id],
                    'requirements' => $data['requirements'][$id] ?? null,
                ]);
            }
            return $quote;
        });

        $request->session()->forget('quote_cart');
        return redirect()->route('quote.thanks', $quote->reference);
    }

    public function thanks(string $reference)
    {
        $quote = QuoteRequest::where('reference', $reference)->firstOrFail();
        return view('website.pages.quotes.thanks', compact('quote'));
    }

    public function trackForm()
    {
        return view('website.pages.quotes.track');
    }

    public function track(Request $request)
    {
        $data = $request->validate(['reference' => ['required', 'string', 'max:32'], 'email' => ['required', 'email', 'max:190']]);
        $quote = QuoteRequest::with('items')->where('reference', $data['reference'])->where('email', $data['email'])->first();
        if (!$quote) return back()->withErrors(['reference' => 'We could not find a quotation matching that reference and email.']);
        return view('website.pages.quotes.track-result', compact('quote'));
    }

    private function cart(Request $request): array
    {
        return (array) $request->session()->get('quote_cart', []);
    }

    private function cartProducts(Request $request): array
    {
        $cart = $this->cart($request);
        $products = Product::whereIn('id', array_keys($cart))->where('is_website_visible', true)->get()->keyBy(fn ($product) => (string) $product->id);
        return [$cart, $products];
    }
}
