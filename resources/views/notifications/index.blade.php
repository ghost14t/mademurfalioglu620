@extends('layouts.master')

@section('title', 'Bildirimler')

@section('content')
<main id="main-content" class="wrap interior-page" style="max-width:860px;">
    <header class="page-intro" style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:1rem;">
        <div>
            <span class="eyebrow"><i class="bi bi-bell"></i> HESAP BİLDİRİMLERİ</span>
            <h1>Bildirimlerim</h1>
            <p style="margin-bottom:0;">Okunmamış bildirim sayısı: <strong>{{ $unreadCount }}</strong></p>
        </div>
        @if($unreadCount)
            <form method="post" action="{{ route('notifications.read-all') }}">
                @csrf @method('PATCH')
                <button class="button button-light" type="submit"><i class="bi bi-check2-all"></i> Tümünü okundu işaretle</button>
            </form>
        @endif
    </header>

    @if(session('success'))
        <div class="alert-box alert-success">{{ session('success') }}</div>
    @endif

    <div class="notif-list">
        @forelse($notifications as $notification)
            @php($data = $notification->data)
            <article class="notif-card {{ $notification->read_at ? '' : 'is-unread' }}">
                <div class="notif-icon"><i class="bi {{ $data['icon'] ?? 'bi-bell' }}"></i></div>
                <div class="notif-body">
                    <div class="notif-head">
                        <h3>{{ $data['title'] ?? 'Bildirim' }}</h3>
                        <small>{{ $notification->created_at->diffForHumans() }}</small>
                    </div>
                    <p>{{ $data['message'] ?? '' }}</p>
                    <div class="notif-actions">
                        <a class="tool-btn is-active" href="{{ route('notifications.open', $notification->id) }}"><i class="bi bi-box-arrow-up-right"></i> Aç</a>
                        @if(!$notification->read_at)
                            <form method="post" action="{{ route('notifications.read', $notification->id) }}">@csrf @method('PATCH')<button class="tool-btn" type="submit"><i class="bi bi-check2"></i> Okundu</button></form>
                        @endif
                        <form method="post" action="{{ route('notifications.destroy', $notification->id) }}" onsubmit="return confirm('Bu bildirim silinsin mi?');">@csrf @method('DELETE')<button class="tool-btn" type="submit"><i class="bi bi-trash"></i> Sil</button></form>
                    </div>
                </div>
            </article>
        @empty
            <div class="content-card">Henüz bildiriminiz bulunmuyor.</div>
        @endforelse
    </div>

    <div style="margin-top:1.5rem;">{{ $notifications->links('pagination.blog') }}</div>
</main>
@endsection
