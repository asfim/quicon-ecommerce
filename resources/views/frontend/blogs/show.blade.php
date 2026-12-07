@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="qbj-page">
    <article>
        <header class="qbj-hero qbj-hero-article">
            <a href="{{ route('blogs.index') }}" class="qbj-back">&larr; Back to Journal</a>
            <h1>{{ $post->title }}</h1>
            <p class="qbj-meta">{{ $post->created_at?->format('d M Y') }} &middot; {{ $post->reading_minutes }} min read</p>
        </header>

        <div class="qbj-article">
            @if($post->image_url)
                <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="qbj-cover">
            @endif
            <p class="qbj-lead">{{ strip_tags($post->summary) }}</p>
            <div class="qbj-prose">
                {!! $post->body_html !!}
            </div>
            <div class="qbj-cta">
                <p>Found your style?</p>
                <a href="{{ route('shop') }}" class="qbj-button">Shop The Collection <span aria-hidden="true">&rarr;</span></a>
            </div>
        </div>
    </article>

    @if($recentPosts->isNotEmpty())
        <section class="qbj-wrap qbj-related" aria-labelledby="qbj-related-heading">
            <h2 id="qbj-related-heading">More From The Journal</h2>
            <div class="qbj-grid">
                @foreach($recentPosts as $recent)
                    @include('frontend.blogs.partials.card', ['post' => $recent])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
