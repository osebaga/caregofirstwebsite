@extends('layouts.admin') @section('title', 'Dashboard') @section('content')
<h1>
    Dashboard overview</h1>
<p>Welcome to the CAREGOFIRST LIMITED content management system.</p>
<div class="stats">
    <div><small>Products</small><strong>{{ $products }}</strong><a href="{{ route('admin.products.index') }}">Manage
            products →</a></div>
    <div><small>Categories</small><strong>{{ $categories }}</strong><a
            href="{{ route('admin.categories.index') }}">Manage categories →</a></div>
    <div><small>News articles</small><strong>{{ $news }}</strong><a href="{{ route('admin.news.index') }}">Manage
            news →</a></div>
    <div><small>Quotation requests</small><strong>{{ $quotes }}</strong><a
            href="{{ route('admin.quotes.index') }}">{{ $pendingQuotes }} pending · Manage quotations →</a></div>
    <div><small>Contact messages</small><strong>{{ $messages }}</strong><a
            href="{{ route('admin.messages.index') }}">{{ $unread }} unread · View messages →</a></div>
    <div><small>Homepage sliders</small><strong>{{ $sliders }}</strong><a
            href="{{ route('admin.sliders.index') }}">Manage sliders →</a></div>
</div>
<div class="panel">
    <h2>Latest quotation requests</h2>
    <table>
        <tr>
            <th>Reference</th>
            <th>Customer</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        @forelse($recentQuotes as $quote)
            <tr>
                <td><a href="{{ route('admin.quotes.show', $quote) }}">{{ $quote->reference }}</a></td>
                <td>{{ $quote->customer_name }}</td>
                <td>{{ ucfirst($quote->status) }}</td>
                <td>{{ $quote->created_at->format('d M Y') }}</td>
        </tr>@empty<tr>
                <td colspan="4">No quotation requests yet.</td>
            </tr>
        @endforelse
    </table>
</div>
<div class="panel">
    <h2>Latest enquiries</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Date</th>
        </tr>
        @forelse($recent as $m)
            <tr>
                <td>{{ $m->name }}</td>
                <td>{{ $m->email }}</td>
                <td><a href="{{ route('admin.messages.show', $m) }}">{{ $m->subject }}</a></td>
                <td>{{ $m->created_at->format('d M Y') }}</td>
        </tr>@empty<tr>
                <td colspan="4">No messages yet.</td>
            </tr>
        @endforelse
    </table>
</div>@endsection
