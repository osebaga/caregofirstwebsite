@extends('layouts.erp.master')
@section('title', 'Review Quotation')
@section('content')
    <div class="admin-heading">
        <div>
            <h1>{{ $quote->reference }}</h1>
            <p>Submitted {{ $quote->created_at->format('d M Y, H:i') }}</p>
        </div><a class="admin-link" href="{{ route('website.quotes.index') }}">← All quotations</a>
    </div>
    <div class="quote-admin-grid">
        <section class="panel">
            <h2>Customer details</h2>
            <dl class="quote-admin-details">
                <dt>Name</dt>
                <dd>{{ $quote->customer_name }}</dd>
                <dt>Company / Institution</dt>
                <dd>{{ $quote->company_name ?: '—' }}</dd>
                <dt>Email</dt>
                <dd><a href="mailto:{{ $quote->email }}">{{ $quote->email }}</a></dd>
                <dt>Phone</dt>
                <dd>{{ $quote->phone }}</dd>
                <dt>Location</dt>
                <dd>{{ collect([$quote->city, $quote->country])->filter()->join(', ') }}</dd>
                <dt>Message</dt>
                <dd>{{ $quote->message ?: '—' }}</dd>
            </dl>
            <h2>Requested products</h2>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Specifications</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($quote->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ $item->requirements ?: '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
        <section class="panel">
            <h2>Process request</h2>
            <form method="POST" action="{{ route('website.quotes.update', $quote) }}" class="admin-quote-form">@csrf
                @method('PUT')<label>Status<select name="status" required>
                        @foreach (['pending', 'reviewing', 'quoted', 'approved', 'rejected', 'closed'] as $status)
                            <option value="{{ $status }}" @selected($quote->status === $status)>{{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select></label><label>Quotation amount (optional)<input type="number" step="0.01" min="0"
                        name="quoted_amount"
                        value="{{ old('quoted_amount', $quote->quoted_amount) }}"></label><label>Currency<select
                        name="currency">
                        <option value="TZS" @selected($quote->currency === 'TZS')>TZS</option>
                        <option value="USD" @selected($quote->currency === 'USD')>USD</option>
                        <option value="EUR" @selected($quote->currency === 'EUR')>EUR</option>
                    </select></label><label>Internal notes / response
                    <textarea name="admin_notes" rows="7">{{ old('admin_notes', $quote->admin_notes) }}</textarea>
                </label><button class="admin-btn" type="submit">Save quotation update</button></form>
            <p class="admin-hint">Status and amount changes are visible to the customer through the quotation tracking page.
                Internal notes are not displayed publicly.</p>
        </section>
    </div>
@endsection
