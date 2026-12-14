<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Portal Pegawai Tim') - IMO BPS Kabupaten Nagan Raya</title>

    @include('layouts.partials.favicon')

    <!-- Core & Plugin Stylesheets -->
    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap-icons/bootstrap-icons.css') }}">

    <!-- Main Custom Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/imo-modules.css') }}">

    @stack('styles')
</head>
<body>

    <!-- Sidebar Khusus Pegawai -->
    @include('layouts.partials.pegawai-sidebar')

    <!-- Main Content Wrapper -->
    <div class="main-wrapper">
        <!-- Top Navbar Pegawai -->
        @include('layouts.partials.pegawai-navbar')

        <!-- Page Content -->
        <main class="flex-grow-1">
            @yield('content')
        </main>

        <!-- Footer -->
        @include('layouts.partials.footer')
    </div>

    <!-- Modal Global Upload Bukti SPJ (dapat dibuka dari sidebar maupun halaman pegawai) -->
    @include('pegawai.partials.modal-upload-spj')

    <!-- Global Toast Notification -->
    <div class="imo-toast-container" id="imoToastContainer"></div>

    <!-- Core Scripts -->
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>

    <script>
        window.showImoToast = function (message, type = 'success') {
            const container = document.getElementById('imoToastContainer');
            if (!container) return;
            const iconMap = {
                success: 'bi-check-circle-fill text-success',
                warning: 'bi-exclamation-triangle-fill text-warning',
                danger: 'bi-x-circle-fill text-danger',
                info: 'bi-info-circle-fill text-primary'
            };
            const el = document.createElement('div');
            el.className = 'toast align-items-center border-0 shadow-lg show mb-2';
            el.style.borderRadius = '14px';
            el.style.backgroundColor = '#ffffff';
            el.setAttribute('role', 'alert');
            el.innerHTML = `
                <div class="d-flex align-items-center p-3 gap-2">
                    <i class="bi ${iconMap[type] || iconMap.success} fs-5"></i>
                    <div class="toast-body p-0 fw-semibold text-dark small">${message}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            `;
            container.appendChild(el);
            setTimeout(() => {
                el.classList.remove('show');
                setTimeout(() => el.remove(), 300);
            }, 4000);
        };

        document.addEventListener('DOMContentLoaded', function () {
            @if (session('success'))
                window.showImoToast(@json(session('success')), 'success');
            @endif
            @if (session('warning'))
                window.showImoToast(@json(session('warning')), 'warning');
            @endif
            @if (session('error'))
                window.showImoToast(@json(session('error')), 'danger');
            @endif
        });
    </script>

    @stack('scripts')
</body>
</html>
