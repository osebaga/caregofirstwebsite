<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\NewsArticle;
use App\Models\ContactMessage;
use App\Models\ProductCategory;
use App\Models\Slider;
use App\Models\QuoteRequest;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', ['products' => Product::count(), 'news' => NewsArticle::count(), 'messages' => ContactMessage::count(), 'unread' => ContactMessage::whereNull('read_at')->count(), 'categories' => ProductCategory::count(), 'sliders' => Slider::count(), 'quotes' => QuoteRequest::count(), 'pendingQuotes' => QuoteRequest::where('status', 'pending')->count(), 'recentQuotes' => QuoteRequest::latest()->take(8)->get(), 'recent' => ContactMessage::latest()->take(8)->get()]);
    }
}
