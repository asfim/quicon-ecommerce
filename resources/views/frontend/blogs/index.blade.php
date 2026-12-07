@extends('layouts.app')

@section('title', 'Journal')

@section('content')
@php
    $featured = $posts->onFirstPage() ? $posts->first() : null;
    $others = $featured ? $posts->getCollection()->slice(1) : $posts->getCollection();
@endphp
<div class="qbj-page">
    <header class="qbj-hero">
        <span class="qbj-eyebrow">Editorial</span>
        <h1>The Style Journal</h1>
        <p>Fit guides, styling ideas and shoe care from QuiconBD.</p>
    </header>

    <div class="qbj-wrap">
        @if($featured)
            <article class="qbj-featured">
                <a href="{{ route('blogs.show', $featured->slug) }}" class="qbj-featured-media" tabindex="-1" aria-hidden="true">
                    @if($featured->image_url)
                        <img src="{{ $featured->image_url }}" alt="" class="qbj-media-backdrop">
                        <img src="{{ $featured->image_url }}" alt="" class="qbj-media-fit">
                    @else
                        <span class="qbj-placeholder">Q</span>
                    @endif
                </a>
                <div class="qbj-featured-body">
                    <span class="qbj-tag">Latest Story</span>
                    <h2><a href="{{ route('blogs.show', $featured->slug) }}">{{ $featured->title }}</a></h2>
                    <p class="qbj-meta">{{ $featured->created_at?->format('d M Y') }} &middot; {{ $featured->reading_minutes }} min read</p>
                    <p class="qbj-featured-text">{{ strip_tags($featured->summary) }}</p>
                    <a href="{{ route('blogs.show', $featured->slug) }}" class="qbj-button">Read Article <span aria-hidden="true">&rarr;</span></a>
                </div>
            </article>
        @endif

        @if($others->isNotEmpty())
            <div class="qbj-grid">
                @foreach($others as $post)
                    @include('frontend.blogs.partials.card')
                @endforeach
            </div>
        @endif

        @if($posts->isEmpty())
            <p class="qbj-empty">No journal posts yet.</p>
        @endif

        @if($posts->hasPages())
            <nav class="qbj-pager" aria-label="Journal pages">
                @if(! $posts->onFirstPage())
                    <a href="{{ $posts->previousPageUrl() }}" rel="prev">&larr; Newer</a>
                @endif
                <span>Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</span>
                @if($posts->hasMorePages())
                    <a href="{{ $posts->nextPageUrl() }}" rel="next">Older &rarr;</a>
                @endif
            </nav>
        @endif
    </div>
</div>
@endsection
