@extends('layouts.master')

@section('title', $title)

@section('content')
<main id="main-content" class="wrap interior-page" style="max-width:640px;">
    <section class="content-card error-card" aria-labelledby="error-title">
        <span class="eyebrow"><span class="status-dot"></span> HATA {{ $statusCode }}</span>
        <p class="error-code">{{ $statusCode }}</p>
        <h1 id="error-title" style="margin:.25rem 0 .65rem;">{{ $title }}</h1>
        <p style="color:var(--muted);margin:0 0 1.5rem;">{{ $message }}</p>
        <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:.75rem;">
            <a class="button button-primary" href="{{ url('/') }}">Anasayfaya Dön <i class="bi bi-house"></i></a>
            @if ($statusCode === 401)
                <a class="button button-light" href="{{ route('login') }}">Giriş Yap</a>
            @elseif ($statusCode === 429 || $statusCode === 419)
                <a class="button button-light" href="{{ url()->previous() }}">Önceki Sayfaya Dön</a>
            @endif
        </div>
    </section>
</main>
@endsection
