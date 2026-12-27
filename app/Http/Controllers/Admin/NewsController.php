<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsArticle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index()
    {
        return view('admin.news.index', ['items' => NewsArticle::latest()->paginate(15)]);
    }
    public function create()
    {
        return view('admin.news.form', ['item' => new NewsArticle]);
    }
    public function store(Request $r)
    {
        $d = $this->data($r);
        $d['slug'] = $this->slug($d['slug'] ?: $d['title']);
        $d['is_published'] = $r->boolean('is_published');
        $d['published_at'] = $d['is_published'] ? ($d['published_at'] ?? now()) : null;
        if ($r->hasFile('image')) $d['image'] = $r->file('image')->store('news', 'public');
        NewsArticle::create($d);
        return redirect()->route('admin.news.index')->with('success', 'Article created.');
    }
    public function edit(NewsArticle $news)
    {
        return view('admin.news.form', ['item' => $news]);
    }
    public function update(Request $r, NewsArticle $news)
    {
        $d = $this->data($r);
        $d['slug'] = $this->slug($d['slug'] ?: $d['title'], $news->id);
        $d['is_published'] = $r->boolean('is_published');
        $d['published_at'] = $d['is_published'] ? ($d['published_at'] ?? now()) : null;
        if ($r->hasFile('image')) $d['image'] = $r->file('image')->store('news', 'public');
        else unset($d['image']);
        $news->update($d);
        return redirect()->route('admin.news.index')->with('success', 'Article updated.');
    }
    public function destroy(NewsArticle $news)
    {
        $news->delete();
        return back()->with('success', 'Article deleted.');
    }
    private function data($r)
    {
        return $r->validate(['title' => 'required|string|max:190', 'slug' => 'nullable|string|max:200', 'excerpt' => 'nullable|string|max:500', 'body' => 'required|string', 'published_at' => 'nullable|date', 'image' => 'nullable|image|max:5120']);
    }
    private function slug($v, $id = null)
    {
        $base = Str::slug($v);
        $s = $base;
        $i = 2;
        while (NewsArticle::where('slug', $s)->when($id, fn($q) => $q->where('id', '!=', $id))->exists()) $s = $base . '-' . $i++;
        return $s;
    }
}
