@extends('layouts.master')
@section('title', 'Okuma Listem')
@section('content')
<main id="main-content" class="wrap interior-page">
    <header class="page-intro">
        <span class="eyebrow">KİŞİSEL ARŞİVİM</span>
        <h1>Okuma <span>Listem</span></h1>
        <p>Sonra okumak veya seyahat planına eklemek için kaydettiğin gezi rehberleri.</p>
    </header>

    @if(session('success'))
        <div class="alert-box alert-success">{{ session('success') }}</div>
    @endif

    @if($blogs->isEmpty())
        <div class="content-card">
            <p style="margin:0 0 1rem;">Okuma listende henüz kayıtlı bir gezi yazısı yok.</p>
            <a class="button button-primary" href="{{ route('blogs.index') }}">Rotaları keşfet</a>
        </div>
    @else
        <div class="post-grid">
            @foreach($blogs as $blog)
                <article class="post-card">
                    <a class="post-card-cover" href="{{ route('blogs.show', $blog->slug) }}">
                        @if($blog->cover_image)<img src="{{ $blog->cover_image }}" alt="{{ $blog->title }}">@endif
                        @if($blog->destination)<span class="post-card-dest"><i class="bi bi-geo-alt"></i> {{ $blog->destination }}</span>@endif
                    </a>
                    <div class="post-card-body">
                        <h3><a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a></h3>
                        <p>{{ \Illuminate\Support\Str::limit($blog->excerpt ?: strip_tags($blog->content), 110) }}</p>
                        <div class="post-meta">
                            <span><i class="bi bi-clock"></i> {{ $blog->reading_time }} dk</span>
                            <form method="POST" action="{{ route('reading-list.toggle', $blog) }}">
                                @csrf
                                <button type="submit" class="tool-btn"><i class="bi bi-bookmark-x"></i> Kaldır</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div style="margin-top:1.5rem;">{{ $blogs->links('pagination.blog') }}</div>
    @endif
</main>
@endsection
