@extends('layouts.erp.master')
@section('content')
    <div class="container-fluid py-3">
        <h3>Website: Contact Us</h3>
        <p class="text-muted">These details are shown on the public Contact Us page.</p>
        @if ($errors->any())
            <div class="alert alert-danger">Please check the form fields.</div>
        @endif
        <form method="POST" action="{{ route('website.contact.update') }}" class="card">
            <div class="card-body">@csrf @method('PUT')
                <div class="mb-3"><label class="form-label">Page title</label><input class="form-control" name="title"
                        value="{{ old('title', $contact->title) }}" required></div>
                <div class="mb-3"><label class="form-label">Introduction</label>
                    <textarea class="form-control" rows="3" name="description">{{ old('description', $contact->description) }}</textarea>
                </div>
                <div class="mb-3"><label class="form-label">Email address</label><input class="form-control"
                        type="email" name="email" value="{{ old('email', $contact->email) }}"></div>
                <div class="mb-3"><label class="form-label">Telephone</label><input class="form-control" name="phone"
                        value="{{ old('phone', $contact->phone) }}"></div>
                <div class="mb-3"><label class="form-label">WhatsApp number</label><input class="form-control"
                        name="whatsapp" value="{{ old('whatsapp', $contact->whatsapp) }}"></div>
                <div class="mb-3"><label class="form-label">Physical address</label>
                    <textarea class="form-control" rows="2" name="address">{{ old('address', $contact->address) }}</textarea>
                </div>
                <div class="mb-3"><label class="form-label">Google Maps URL</label>
                    <textarea class="form-control" rows="2" name="map_url">{{ old('map_url', $contact->map_url) }}</textarea>
                </div>
                <div class="form-check mb-3"><input type="checkbox" class="form-check-input" name="is_active" value="1"
                        @checked(old('is_active', $contact->is_active))><label class="form-check-label">Publish contact details</label></div>
                <button class="btn btn-primary">Save Contact Details</button> <a href="{{ route('website.index') }}"
                    class="btn btn-light">Back</a>
            </div>
        </form>
    </div>
@endsection
