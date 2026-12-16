@extends('layouts.app')
@section('title','News')
@section('content')
<section class="page-hero"><span class="eyebrow">NEWS & INSIGHTS</span><h1>What's happening at CAREGOFIRST LIMITED.</h1><p>Company updates, product news and useful healthcare insights.</p></section>
<section class="section container"><div class="news-grid">
@forelse($articles as $article)<a class="news-card" href="{{ route('news.show',$article->slug) }}"><div class="news-art">@if($article->image)<img src="{{ asset('storage/'.$article->image) }}" alt="{{ $article->title }}">@else CAREGOFIRST <span>NEWS</span>@endif</div><div class="news-info"><small>{{ optional($article->published_at)->format('d M Y') }}</small><h3>{{ $article->title }}</h3><p>{{ $article->excerpt }}</p></div></a>@empty<div class="empty-state">There are no published articles yet.</div>@endforelse
</div><div class="pagination">{{ $articles->links() }}</div></section>
@endsection
