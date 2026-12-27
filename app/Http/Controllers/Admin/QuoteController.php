<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    private const STATUSES = ['pending', 'reviewing', 'quoted', 'approved', 'rejected', 'closed'];

    public function index(Request $request)
    {
        $query = QuoteRequest::withCount('items')->latest();
        if ($request->filled('status') && in_array($request->status, self::STATUSES, true)) $query->where('status', $request->status);
        if ($request->filled('q')) {
            $term = trim((string) $request->q);
            $query->where(fn($q) => $q->where('reference', 'like', "%{$term}%")->orWhere('customer_name', 'like', "%{$term}%")->orWhere('company_name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%"));
        }
        return view('website.quotes.index', ['items' => $query->paginate(20)->withQueryString(), 'statuses' => self::STATUSES]);
    }

    public function show(QuoteRequest $quote)
    {
        $quote->load('items');
        return view('website.quotes.show', compact('quote'));
    }

    public function update(Request $request, QuoteRequest $quote)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', self::STATUSES)],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
            'quoted_amount' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'currency' => ['required', 'in:TZS,USD,EUR'],
        ]);
        $data['processed_at'] = in_array($data['status'], ['quoted', 'approved', 'rejected', 'closed'], true) ? now() : null;
        $quote->update($data);
        return back()->with('success', 'Quotation request updated.');
    }
}
