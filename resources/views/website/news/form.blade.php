@extends('layouts.erp.master')
@section('content')
    <div class="container-fluid py-3">
        <h3>{{ $item->exists ? 'Edit' : 'Add' }} Website Article</h3>
        <form class="card" method="POST" enctype="multipart/form-data"
            action="{{ $item->exists ? route('website.news.update', $item) : route('website.news.store') }}">
            <div class="card-body">@csrf @if ($item->exists)
                    @method('PUT')
                @endif
                <div class="mb-3"><label class="form-label">Title</label><input class="form-control" name="title"
                        value="{{ old('title', $item->title) }}" required></div>
                <div class="mb-3"><label class="form-label">Short summary</label>
                    <textarea class="form-control" name="excerpt" rows="2">{{ old('excerpt', $item->excerpt) }}</textarea>
                </div>
                <div class="mb-3"><label class="form-label">Article content</label>
                    <textarea class="form-control" name="body" rows="10" required>{{ old('body', $item->body) }}</textarea>
                </div>
                <div class="mb-3"><label class="form-label">Featured image</label><input class="form-control"
                        type="file" name="image" accept="image/*"></div>
                <div class="mb-3"><label class="form-label">Publish date</label><input class="form-control"
                        type="datetime-local" name="published_at"
                        value="{{ old('published_at', $item->published_at?->format('Y-m-d\\TH:i')) }}"></div>
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_published"
                        value="1" @checked(old('is_published', $item->is_published))><label class="form-check-label">Publish on
                        website</label></div><button class="btn btn-primary">Save Article</button> <a class="btn btn-light"
                    href="{{ route('website.news.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
