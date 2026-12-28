@extends('layouts.app')
@section('title',$article->title)
@section('content')
<section class="page-hero"><span class="eyebrow">NEWS & INSIGHTS · {{ optional($article->published_at)->format('d M Y') }}</span><h1>{{ $article->title }}</h1><p>{{ $article->excerpt }}</p></section>
<section class="section container article-body">@if($article->image)<img class="article-cover" src="{{ asset('storage/'.$article->image) }}" alt="{{ $article->title }}">@endif<p style="white-space:pre-line">{{ $article->body }}</p><a href="{{ route('news') }}" class="text-link">← Back to news</a></section>
@endsection
