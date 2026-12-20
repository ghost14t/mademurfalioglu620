@extends('layouts.admin.master')
@section('title', 'Konu Önerileri')
@section('page-title', 'Okuyucu Rota & Konu Önerileri')

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Gelen Konu Önerileri</h3></div>
    @if(session('success'))<div class="alert alert-success m-3 mb-0">{{ session('success') }}</div>@endif
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Öneren</th><th>Konu / Rota</th><th>Mesaj</th><th>Durum</th><th>Tarih</th><th class="text-end">İşlem</th></tr>
            </thead>
            <tbody>
            @forelse($suggestions as $item)
                <tr>
                    <td><strong>{{ $item->name }}</strong><div class="small text-body-secondary">{{ $item->email }}</div></td>
                    <td><strong>{{ $item->topic }}</strong></td>
                    <td class="small">{{ \Illuminate\Support\Str::limit($item->message, 120) ?: '—' }}</td>
                    <td>
                        <span class="badge {{ $item->status === 'kabul' ? 'text-bg-success' : ($item->status === 'ret' ? 'text-bg-danger' : 'text-bg-warning') }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td class="text-nowrap small">{{ $item->created_at->format('d.m.Y H:i') }}</td>
                    <td class="text-end text-nowrap">
                        <form method="POST" action="{{ route('admin.topic-suggestions.status', $item) }}" class="d-inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="kabul">
                            <button class="btn btn-outline-success btn-sm">Kabul</button>
                        </form>
                        <form method="POST" action="{{ route('admin.topic-suggestions.status', $item) }}" class="d-inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="ret">
                            <button class="btn btn-outline-secondary btn-sm">Reddet</button>
                        </form>
                        @if(auth()->user()->role === 'yönetici')
                            <form method="POST" action="{{ route('admin.topic-suggestions.destroy', $item) }}" class="d-inline" data-swal-confirm="Bu konu önerisi silinsin mi?">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">Sil</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-body-secondary py-4">Henüz konu önerisi yok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($suggestions->hasPages())<div class="card-footer">{{ $suggestions->links('pagination::bootstrap-5') }}</div>@endif
</div>
@endsection
