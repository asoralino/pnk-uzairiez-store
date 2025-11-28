<!DOCTYPE html>
<html lang="en">

<head>
    @include('backend.layouts.partials/title-meta', ['title' => $title])
    <!-- Iconify Icons -->
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>

    {{-- Vite CSS --}}
    @vite(['resources/scss/app.scss', 'resources/scss/icons.scss'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('css')
</head>

<body>

<div class="wrapper">

    @include("backend.layouts.partials/topbar", ['title' => $title])
    @include('backend.layouts.partials/main-nav')

    <div class="page-content">
        <div class="container-fluid">
            {{-- Success/Error messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>

        @include("backend.layouts.partials/footer")

    </div>

</div>

@include("backend.layouts.partials/right-sidebar")

{{-- Vite JS --}}
@vite(['resources/js/app.js', 'resources/js/config.js', 'resources/js/layout.js'])

{{-- Page-specific scripts --}}
@yield('script')

</body>

</html>

