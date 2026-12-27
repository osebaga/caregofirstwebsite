@extends('layouts.admin') @section('title', 'About Us Content') @section('content')
<h1>About Us Management</h1>
<p>Manage the company profile displayed on the public About Us page.</p>
<form class="panel edit" method="POST" action="{{ route('admin.about.update') }}" enctype="multipart/form-data">@csrf
    @method('PUT')
    <label>Page title<input name="title" value="{{ old('title', $about->title) }}" required></label>
    <label>Subtitle<input name="subtitle" value="{{ old('subtitle', $about->subtitle) }}"></label>
    <label>Company description
        <textarea name="description" rows="6">{{ old('description', $about->description) }}</textarea>
    </label>
    <label>Mission
        <textarea name="mission" rows="4">{{ old('mission', $about->mission) }}</textarea>
    </label>
    <label>Vision
        <textarea name="vision" rows="4">{{ old('vision', $about->vision) }}</textarea>
    </label>
    <label>Core values <small>Enter one value per line</small>
        <textarea name="core_values" rows="4">{{ old('core_values', is_array($about->core_values) ? implode("\n", $about->core_values) : $about->core_values) }}</textarea>
    </label>
    <label>Official slogan<input name="slogan" value="{{ old('slogan', $about->slogan) }}" required></label>
    <label>About Us image<input type="file" name="image" accept="image/*"></label>
    @if ($about->image)
        <img src="{{ asset('storage/' . $about->image) }}" style="max-width:240px" alt="About image">
    @endif
    <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $about->is_active))> Publish About Us
        page</label><button class="button">Save About Us</button>
</form>@endsection
