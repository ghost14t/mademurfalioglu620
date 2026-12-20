@extends('layouts.admin.master')
@section('title', 'Etkinlik Günlüğü')
@section('page-title', 'Etkinlik Günlüğü')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h3 class="card-title">Kim, Neyi, Ne Zaman Değiştirdi?</h3>
        <form method="GET" class="d-flex gap-2">
            <select name="action" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Tüm işlemler</option>
                @foreach($actions as $act)
                    <option value="{{ $act }}" @selected(request('action') === $act)>{{ ucfirst($act) }}</option>
                @endforeach
            </select>
        </form>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Tarih</th><th>Kullanıcı</th><th>İşlem</th><th>Kayıt</th><th>Açıklama</th><th>IP</th></tr>
            </thead>
            <tbody>
            @forelse($logs as $log)
                <tr>
                    <td class="text-nowrap small">{{ $log->created_at?->format('d.m.Y H:i:s') }}</td>
                    <td>{{ $log->user?->name ?? 'Sistem' }}</td>
                    <td><span class="badge text-bg-info">{{ $log->action }}</span></td>
                    <td class="small text-body-secondary">{{ $log->subject_type ? $log->subject_type.' #'.$log->subject_id : '—' }}</td>
                    <td>{{ $log->description }}</td>
                    <td class="small text-body-secondary">{{ $log->ip ?: '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-body-secondary py-4">Henüz kayıtlı etkinlik yok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())<div class="card-footer">{{ $logs->links('pagination::bootstrap-5') }}</div>@endif
</div>
@endsection
