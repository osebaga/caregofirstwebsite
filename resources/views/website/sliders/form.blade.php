@extends('layouts.erp.master')
@section('content')
    <div class="container-fluid py-3">
        <h3>{{ $item->exists ? 'Edit' : 'Add' }} Homepage Slider</h3>
        <form class="card" method="POST" enctype="multipart/form-data"
            action="{{ $item->exists ? route('website.sliders.update', $item) : route('website.sliders.store') }}">
            <div class="card-body">@csrf @if ($item->exists)
                    @method('PUT')
                @endif
                <div class="mb-3"><label class="form-label">Title</label><input class="form-control" name="title"
                        value="{{ old('title', $item->title) }}" required></div>
                <div class="mb-3"><label class="form-label">Subtitle</label>
                    <textarea class="form-control" name="subtitle" rows="2">{{ old('subtitle', $item->subtitle) }}</textarea>
                </div>
                <div class="mb-3"><label class="form-label">Button text</label><input class="form-control"
                        name="button_text" value="{{ old('button_text', $item->button_text) }}"></div>
                <div class="mb-3"><label class="form-label">Button URL</label><input class="form-control"
                        name="button_url" value="{{ old('button_url', $item->button_url) }}"></div>
                <div class="mb-3"><label class="form-label">Sort order</label><input class="form-control" type="number"
                        min="0" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}"></div>
                <div class="mb-3"><label class="form-label">Banner image</label><input class="form-control" type="file"
                        name="image" accept="image/*" {{ $item->exists ? '' : 'required' }}></div>
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_active" value="1"
                        @checked(old('is_active', $item->is_active ?? true))><label class="form-check-label">Show on homepage</label></div><button
                    class="btn btn-primary">Save Slider</button> <a class="btn btn-light"
                    href="{{ route('website.sliders.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
