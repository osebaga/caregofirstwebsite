@extends('layouts.admin') @section('title', 'Administrator') @section('content')<h1>
    {{ $item->exists ? 'Edit administrator' : 'Add administrator' }}</h1>
<form class="panel edit" method="POST"
    action="{{ $item->exists ? route('admin.users.update', $item) : route('admin.users.store') }}">@csrf @if ($item->exists)
        @method('PUT')
    @endif
    <label>Full name<input name="name" required value="{{ old('name', $item->name) }}"></label><label>Email<input
            type="email" name="email" required value="{{ old('email', $item->email) }}"></label><label>Password
        {{ $item->exists ? '(leave blank to keep current)' : '' }}<input type="password" name="password"
            {{ $item->exists ? '' : 'required' }} minlength="10"></label><label>Confirm password<input type="password"
            name="password_confirmation" {{ $item->exists ? '' : 'required' }}></label><label>Role<select name="role">
            <option value="admin" {{ old('role', $item->role ?? 'admin') === 'admin' ? 'selected' : '' }}>Administrator</option>
            <option value="editor" {{ old('role', $item->role ?? 'admin') === 'editor' ? 'selected' : '' }}>Editor</option>
        </select></label><label class="check"><input type="checkbox" name="is_active" value="1"
            {{ old('is_active', $item->exists ? $item->is_active : true) ? 'checked' : '' }}> Active account</label><button
        class="button">Save administrator</button>
</form>@endsection
