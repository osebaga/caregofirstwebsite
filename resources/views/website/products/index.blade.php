@extends('layouts.admin') @section('title', 'Products') @section('content')
<div class="heading">
    <div>
        <h1>Products</h1>
        <p>Add, update or remove products.</p>
    </div><a class="button" href="{{ route('admin.products.create') }}">+ Add product</a>
</div>
<div class="panel">
    <table>
        <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Active</th>
            <th>Actions</th>
        </tr>
        @forelse($items as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->website_category_label }}</td>
                <td>{{ $item->is_active ? 'Yes' : 'No' }}</td>
                <td><a href="{{ route('admin.products.edit', $item) }}">Edit</a>
                    <form class="inline" method="POST" action="{{ route('admin.products.destroy', $item) }}">@csrf
                        @method('DELETE')<button onclick="return confirm('Delete this product?')">Delete</button></form>
                </td>
        </tr>@empty<tr>
                <td colspan="4">No products found.</td>
            </tr>
        @endforelse
    </table>{{ $items->links() }}
</div>
@endsection
