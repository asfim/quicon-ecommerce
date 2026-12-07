{{-- @param \App\Models\BlogPost $post --}}
<article class="qbj-card">
    <a href="{{ route('blogs.show', $post->slug) }}" class="qbj-card-media" tabindex="-1" aria-hidden="true">
        @if($post->image_url)
            <img src="{{ $post->image_url }}" alt="" class="qbj-media-backdrop" loading="lazy">
            <img src="{{ $post->image_url }}" alt="" class="qbj-media-fit" loading="lazy">
        @else
            <span class="qbj-placeholder">Q</span>
        @endif
    </a>
    <div class="qbj-card-body">
        <p class="qbj-meta">{{ $post->created_at?->format('d M Y') }} &middot; {{ $post->reading_minutes }} min read</p>
        <h2 class="qbj-card-title"><a href="{{ route('blogs.show', $post->slug) }}">{{ $post->title }}</a></h2>
        <p class="qbj-card-text">{{ \Illuminate\Support\Str::limit(strip_tags($post->summary), 120) }}</p>
        <a href="{{ route('blogs.show', $post->slug) }}" class="qbj-more" aria-label="Read {{ $post->title }}">Read Article <span aria-hidden="true">&rarr;</span></a>
    </div>
</article>
