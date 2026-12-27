@extends('layouts.admin') @section('title', 'Administrator accounts') @section('content')
<div class="heading">
    <div>
        <h1>Administrator accounts</h1>
        <p>Manage administrator accounts displayed by your website.</p>
    </div><a class="button" href="{{ route('admin.users.create') }}">+ Add new</a>
</div>
<div class="panel">
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
        @forelse($items as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->email }}</td>
                <td>{{ $item->role }}</td>
                <td><a href="{{ route('admin.users.edit', $item) }}">Edit</a>
                    <form class="inline" method="POST" action="{{ route('admin.users.destroy', $item) }}">@csrf
                        @method('DELETE')<button onclick="return confirm('Delete this item?')">Delete</button></form>
                </td>
        </tr>@empty<tr>
                <td colspan="4">No records found.</td>
            </tr>
        @endforelse
    </table>{{ $items->links() }}
</div>@endsection
