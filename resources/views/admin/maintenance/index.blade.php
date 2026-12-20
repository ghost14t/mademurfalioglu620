@extends('layouts.admin.master')
@section('title', 'Bakım Modu')
@section('page-title', 'Bakım Modu Yönetimi')

@section('content')
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="card">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h4 class="mb-1">
                    Site Durumu:
                    @if($isDown)
                        <span class="badge text-bg-danger">Bakım Modunda (503)</span>
                    @else
                        <span class="badge text-bg-success">Yayında (Açık)</span>
                    @endif
                </h4>
                <p class="text-body-secondary mb-0">
                    Bakım modu açıldığında normal ziyaretçiler özel <strong>503 Bakım Sayfası</strong> görür.
                    Yöneticiler gizli geçiş adresiyle siteye erişmeye devam edebilir.
                </p>
            </div>
            <form method="POST" action="{{ route('admin.maintenance.toggle') }}">
                @csrf
                @if($isDown)
                    <button type="submit" class="btn btn-success btn-lg"><i class="bi bi-play-circle me-1"></i>Bakım Modunu Kapat (Yayına Al)</button>
                @else
                    <button type="submit" class="btn btn-danger btn-lg"><i class="bi bi-tools me-1"></i>Bakım Modunu Aç</button>
                @endif
            </form>
        </div>

        <hr class="my-4">
        <h6>Yönetici Geçiş Bağlantısı (Secret Bypass)</h6>
        <p class="small text-body-secondary mb-2">Bakım modu açıkken başka bir tarayıcıdan yönetici olarak girmek için:</p>
        <code>{{ $secretUrl }}</code>
        <p class="small text-body-secondary mt-3 mb-0">Terminalden manuel kullanım: <code>php artisan down --secret="pusula-admin"</code> / <code>php artisan up</code></p>
    </div>
</div>
@endsection
