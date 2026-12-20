@foreach ($blogs as $blog)
    <article class="blog-row">
        <a class="blog-row-thumb" href="{{ route('blogs.show', $blog->slug) }}">
            @if ($blog->cover_image)
                <img src="{{ $blog->cover_image }}" alt="{{ $blog->title }}" loading="lazy">
            @else
                <div style="width:100%;height:100%;display:grid;place-items:center;color:var(--muted);font-size:1.6rem;"><i class="bi bi-compass"></i></div>
            @endif
        </a>
        <div class="blog-row-copy">
            <span class="post-category">
                @forelse ($blog->categories as $category)
                    <a href="{{ route('blogs.index', ['kategori' => $category->slug]) }}">{{ $category->name }}</a>@if (! $loop->last) · @endif
                @empty
                    <span>Gezi</span>
                @endforelse
            </span>
            <h2><a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a></h2>
            <p>{{ \Illuminate\Support\Str::limit($blog->excerpt ?: strip_tags($blog->content), 155) }}</p>
            <div class="blog-row-meta">
                @if ($blog->destination)<span><i class="bi bi-geo-alt"></i> {{ $blog->destination }}</span>@endif
                <span><i class="bi bi-clock"></i> {{ $blog->reading_time }} dk okuma</span>
                <span><i class="bi bi-eye"></i> {{ number_format($blog->views_count) }}</span>
                <time datetime="{{ optional($blog->published_at ?? $blog->created_at)->toAtomString() }}">{{ optional($blog->published_at ?? $blog->created_at)->format('d.m.Y') }}</time>
            </div>
        </div>
        <a class="blog-arrow" href="{{ route('blogs.show', $blog->slug) }}" aria-label="{{ $blog->title }} yazısını oku">↗</a>
    </article>
@endforeach
