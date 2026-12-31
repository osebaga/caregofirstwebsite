@extends('layouts.erp.master')
@section('title', 'Quotation Requests')
@section('content')
    <div class="admin-heading">
        <div>
            <h1>Quotation requests</h1>
            <p>Review product enquiries submitted by customers.</p>
        </div>
    </div>
    <form class="admin-filter" method="GET"><input name="q" value="{{ request('q') }}"
            placeholder="Search reference, customer or email"><select name="status">
            <option value="">All statuses</option>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <button class="admin-btn" type="submit">Filter</button>
    </form>
    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Customer</th>
                    <th>Products</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td><strong>{{ $item->reference }}</strong></td>
                        <td>{{ $item->customer_name }}<small class="table-sub">{{ $item->email }}</small></td>
                        <td>{{ $item->items_count }}</td>
                        <td><span class="quote-status-pill status-{{ $item->status }}">{{ ucfirst($item->status) }}</span>
                        </td>
                        <td>{{ $item->created_at->format('d M Y') }}</td>
                        <td><a class="admin-link" href="{{ route('website.quotes.show', $item) }}">Review →</a></td>
                </tr>@empty<tr>
                        <td colspan="6">No quotation requests found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="admin-pagination">{{ $items->links() }}</div>
    </div>
@endsection
