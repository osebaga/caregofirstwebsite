@extends('layouts.erp.master') @section('title', 'View message') @section('content')<h1>{{ $message->subject }}</h1>
<div class="panel">
    <p><b>From:</b> {{ $message->name }} ({{ $message->email }})</p>
    <p><b>Phone:</b> {{ $message->phone ?: 'Not provided' }}</p>
    <p><b>Received:</b> {{ $message->created_at->format('d M Y H:i') }}</p>
    <hr>
    <p style="white-space:pre-wrap">{{ $message->message }}</p><a class="button"
        href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}">Reply by email</a>
    <form class="inline" method="POST" action="{{ route('admin.messages.destroy', $message) }}">@csrf
        @method('DELETE')<button onclick="return confirm('Delete this message?')">Delete message</button></form> <a
        href="{{ route('admin.messages.index') }}">Back</a>
</div>@endsection
