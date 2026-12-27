@extends('layouts.erp.master') @section('title', 'Messages') @section('content')<h1>
    Contact messages</h1>
<p>Enquiries sent through the public contact form.</p>
<div class="panel">
    <table>
        <tr>
            <th>Status</th>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Received</th>
            <th>Action</th>
        </tr>
        @forelse($items as $item)
            <tr>
                <td>{{ $item->read_at ? 'Read' : 'Unread' }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->email }}</td>
                <td>{{ $item->subject }}</td>
                <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                <td><a href="{{ route('admin.messages.show', $item) }}">Open</a></td>
        </tr>@empty<tr>
                <td colspan="6">No messages received.</td>
            </tr>
        @endforelse
    </table>{{ $items->links() }}
</div>@endsection
