@extends('layouts.erp.master')
@section('content')
    <div class="container-fluid py-3">
        <h3>Website: About Us</h3>
        <p class="text-muted">Changes here appear on the public About Us page.</p>
        @if ($errors->any())
            <div class="alert alert-danger">Please check the form fields.</div>
        @endif
        <form method="POST" action="{{ route('website.about.update') }}" enctype="multipart/form-data" class="card">
            <div class="card-body">@csrf @method('PUT')
                <div class="mb-3"><label class="form-label">Page title</label><input class="form-control" name="title"
                        required value="{{ old('title', $about->title) }}"></div>
                <div class="mb-3"><label class="form-label">Subtitle</label><input class="form-control" name="subtitle"
                        value="{{ old('subtitle', $about->subtitle) }}"></div>
                <div class="mb-3"><label class="form-label">Company introduction</label>
                    <textarea class="form-control" rows="6" name="description">{{ old('description', $about->description) }}</textarea>
                </div>
                <div class="mb-3"><label class="form-label">Mission</label>
                    <textarea class="form-control" rows="3" name="mission">{{ old('mission', $about->mission) }}</textarea>
                </div>
                <div class="mb-3"><label class="form-label">Vision</label>
                    <textarea class="form-control" rows="3" name="vision">{{ old('vision', $about->vision) }}</textarea>
                </div>
                <div class="mb-3"><label class="form-label">Core values (text or JSON)</label>
                    <textarea class="form-control" rows="3" name="core_values">{{ old('core_values', is_array($about->core_values) ? json_encode($about->core_values) : $about->core_values) }}</textarea>
                </div>
                <div class="mb-3"><label class="form-label">Official slogan</label><input class="form-control"
                        name="slogan" required value="{{ old('slogan', $about->slogan) }}"></div>
                <div class="mb-3"><label class="form-label">Company profile image</label><input type="file"
                        class="form-control" name="image" accept="image/*"></div>
                <div class="form-check mb-3"><input type="checkbox" class="form-check-input" name="is_active" value="1"
                        @checked(old('is_active', $about->is_active))><label class="form-check-label">Publish on website</label></div>
                <button class="btn btn-primary">Save About Us</button> <a href="{{ route('website.index') }}"
                    class="btn btn-light">Back</a>
            </div>
        </form>
    </div>
@endsection
