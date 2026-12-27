@extends('layouts.erp.master')
@section('content')
    <div class="container-fluid py-3">
        <div class="d-flex justify-content-between mb-3">
            <div>
                <h3>Homepage Sliders</h3>
                <p class="text-muted">Manage the banners shown on the public homepage.</p>
            </div><a class="btn btn-primary" href="{{ route('website.sliders.create') }}">Add Slider</a>
        </div>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="card">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Order</th>
                            <th>Active</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ $item->title }}</td>
                                <td>{{ $item->sort_order }}</td>
                                <td>{{ $item->is_active ? 'Yes' : 'No' }}</td>
                                <td class="text-end"><a class="btn btn-sm btn-outline-primary"
                                        href="{{ route('website.sliders.edit', $item) }}">Edit</a>
                                    <form class="d-inline" method="POST"
                                        action="{{ route('website.sliders.destroy', $item) }}">@csrf
                                        @method('DELETE')<button class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Delete this slider?')">Delete</button></form>
                                </td>
                        </tr>@empty<tr>
                                <td colspan="4" class="text-center">No homepage sliders.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-body">{{ $items->links() }}</div>
        </div>
    </div>
@endsection
