<!doctype html>
<html lang="tr" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>@yield('title', 'Yönetim Paneli') · {{ $siteSettings->site_name }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/pusula-logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('admintema/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-pusula.css') }}">
    @stack('styles')
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    @if(auth()->check() && session()->has('impersonator_id'))
        <div class="alert alert-warning rounded-0 mb-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span>Yönetici oturumu: <strong>{{ auth()->user()->name }}</strong> hesabını görüntülüyorsunuz.</span>
            <form method="post" action="{{ route('impersonation.stop') }}">@csrf<button class="btn btn-sm btn-dark" type="submit">Yönetici hesabına dön</button></form>
        </div>
    @endif
    @include('layouts.admin.header')
    @include('layouts.admin.sidebar')
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6"><h3 class="mb-0">@yield('page-title', 'Panel')</h3></div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Yönetim</a></li>
                            <li class="breadcrumb-item active" aria-current="page">@yield('page-title', 'Panel')</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="app-content"><div class="container-fluid">@yield('content')</div></div>
    </main>
    @include('layouts.admin.footer')
</div>
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('admintema/js/adminlte.min.js') }}"></script>
@stack('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.querySelector('.sidebar-wrapper');
    if (wrapper && window.innerWidth > 992 && window.OverlayScrollbarsGlobal?.OverlayScrollbars) {
        window.OverlayScrollbarsGlobal.OverlayScrollbars(wrapper, {
            scrollbars: { theme: 'os-theme-light', autoHide: 'leave', clickScroll: true }
        });
    }
});

document.addEventListener('submit', function (event) {
    const form = event.target.closest('form[data-swal-confirm]');
    if (!form || form.dataset.confirmed === 'true') return;

    event.preventDefault();
    Swal.fire({
        title: form.dataset.swalTitle || 'Emin misiniz?',
        text: form.dataset.swalConfirm,
        icon: form.dataset.swalIcon || 'warning',
        showCancelButton: true,
        confirmButtonText: form.dataset.swalButton || 'Evet, devam et',
        cancelButtonText: 'Vazgeç',
        confirmButtonColor: form.dataset.swalColor || '#dc3545',
        cancelButtonColor: '#6c757d',
        reverseButtons: true
    }).then(function (result) {
        if (result.isConfirmed) {
            form.dataset.confirmed = 'true';
            HTMLFormElement.prototype.submit.call(form);
        }
    });
});
</script>
</body>
</html>
