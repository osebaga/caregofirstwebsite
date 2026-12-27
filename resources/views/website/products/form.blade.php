@extends('layouts.admin') @section('title', 'Product') @section('content')
<h1>
    {{ $item->exists ? 'Edit product' : 'Add product' }}</h1>
<form class="panel edit" method="POST" enctype="multipart/form-data"
    action="{{ $item->exists ? route('admin.products.update', $item) : route('admin.products.store') }}">@csrf @if ($item->exists)
        @method('PUT')
    @endif
    <label>Product name<input name="name" required value="{{ old('name', $item->name) }}"></label><label>Slug
        (optional)<input name="slug" value="{{ old('slug', $item->slug) }}"></label><label>Category<select
            name="website_category_id">
            <option value="">Choose category</option>
            @foreach (\App\Models\ProductCategory::where('is_active', true)->orderBy('name')->get() as $category)
                <option value="{{ $category->id }}"
                    {{ old('website_category_id', $item->website_category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}</option>
            @endforeach
        </select></label><label>Category label (optional)<input name="website_category_label"
            value="{{ old('website_category_label', $item->website_category_label) }}"></label><label>Short description
        <textarea name="summary">{{ old('summary', $item->summary) }}</textarea>
    </label><label>Full description
        <textarea name="description" rows="5">{{ old('description', $item->description) }}</textarea>
    </label><label>Product image<input type="file" name="image" accept="image/*"></label><label
        class="check"><input type="checkbox" name="is_active" value="1"
            {{ old('is_active', $item->exists ? $item->is_active : true) ? 'checked' : '' }}> Display product on
        website</label><button class="button">Save product</button> <a
        href="{{ route('admin.products.index') }}">Cancel</a>
</form>
@endsection
