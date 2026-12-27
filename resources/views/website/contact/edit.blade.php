@extends('layouts.erp.master') @section('title', 'Contact Details') @section('content')
<h1>Contact Us Management</h1>
<p>Manage the contact details and introduction displayed on the public Contact Us page.</p>
<form class="panel edit" method="POST" action="{{ route('admin.contact.update') }}">@csrf @method('PUT')
    <label>Page title<input name="title" value="{{ old('title', $contact->title) }}" required></label>
    <label>Introduction
        <textarea name="description" rows="4">{{ old('description', $contact->description) }}</textarea>
    </label>
    <label>Company email<input type="email" name="email" value="{{ old('email', $contact->email) }}"></label>
    <label>Telephone<input name="phone" value="{{ old('phone', $contact->phone) }}"></label>
    <label>WhatsApp number<input name="whatsapp" value="{{ old('whatsapp', $contact->whatsapp) }}"></label>
    <label>Physical address<input name="address" value="{{ old('address', $contact->address) }}"></label>
    <label>Google Maps link<input type="url" name="map_url" value="{{ old('map_url', $contact->map_url) }}"></label>
    <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $contact->is_active))> Publish Contact Us
        page</label><button class="button">Save Contact Details</button>
</form>@endsection
