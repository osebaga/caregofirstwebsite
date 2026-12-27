@extends('layouts.erp.master')
@section('content')
    <div class="container-fluid py-3">
        <h3>Website Settings</h3>
        <p class="text-muted">Manage the public website identity and footer details.</p>
        @if ($errors->any())
            <div class="alert alert-danger">Please check the form fields.</div>
        @endif
        <form method="POST" enctype="multipart/form-data" action="{{ route('website.settings.update') }}" class="card">
            <div class="card-body">
                @csrf @method('PUT')
                @foreach (['site_name' => 'Website name', 'tagline' => 'Slogan', 'email' => 'Email', 'phone' => 'Telephone', 'whatsapp' => 'WhatsApp', 'address' => 'Address', 'facebook' => 'Facebook URL', 'instagram' => 'Instagram URL', 'linkedin' => 'LinkedIn URL', 'footer_text' => 'Footer text'] as $key => $label)
                    <div class="mb-3">
                        <label class="form-label">{{ $label }}</label>
                        <input class="form-control" name="{{ $key }}" value="{{ old($key, $settings[$key] ?? '') }}"></div>
                @endforeach
                <div class="mb-3"><label class="form-label">Website logo</label><input class="form-control" type="file"
                        name="logo" accept="image/*"></div><button class="btn btn-primary">Save Website Settings</button>
                <a href="{{ route('website.index') }}" class="btn btn-light">Back</a>
            </div>
        </form>
    </div>
@endsection
