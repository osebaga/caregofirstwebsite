<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;

class MessageController extends Controller
{
    public function index()
    {
        return view('erp.website.messages.index', ['items' => ContactMessage::latest()->paginate(20)]);
    }
    public function show(ContactMessage $message)
    {
        if (!$message->read_at) {
            $message->update(['read_at' => now()]);
        }
        return view('erp.website.messages.show', compact('message'));
    }
    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('erp.website.messages.index')->with('success', 'Message deleted.');
    }
}
