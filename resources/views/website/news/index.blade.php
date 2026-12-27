@extends('layouts.erp.master')
@section('content')
    <div class="container-fluid py-3">
        <div class="d-flex justify-content-between mb-3">
            <div>
                <h3>Website News & Updates</h3>
                <p class="text-muted">Publish news and articles on the public website.</p>
            </div><a class="btn btn-primary" href="{{ route('website.news.create') }}">Add Article</a>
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
                            <th>Published</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ $item->title }}</td>
                                <td>{{ $item->is_published ? 'Yes' : 'No' }}</td>
                                <td>{{ optional($item->published_at)->format('d M Y') }}</td>
                                <td class="text-end"><a class="btn btn-sm btn-outline-primary"
                                        href="{{ route('website.news.edit', $item) }}">Edit</a>
                                    <form class="d-inline" method="POST"
                                        action="{{ route('website.news.destroy', $item) }}">@csrf
                                        @method('DELETE')<button class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Delete this article?')">Delete</button></form>
                                </td>
                        </tr>@empty<tr>
                                <td colspan="4" class="text-center">No news articles yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-body">{{ $items->links() }}</div>
        </div>
    </div>
@endsection
