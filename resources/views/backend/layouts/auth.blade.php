<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
    @include('backend.layouts.partials/title-meta', ['title' => $title])
    @yield('css')
    @include('backend.layouts.partials/head-css')
</head>

<body class="h-100">

@yield('content')

@include("backend.layouts.partials/footer-scripts")
@vite(['resources/js/app.js','resources/js/layout.js'])

</body>

</html>
