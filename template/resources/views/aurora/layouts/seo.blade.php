<!DOCTYPE html>
<html lang="{{ str_replace('_','-',strtolower(app()->getLocale())) }}" data-bs-theme="light">

<head>
    @include('aurora.layouts._header')
    @include('aurora.layouts._seoheader')
    @include('aurora.layouts._css')
</head>

<body class="d-flex flex-column min-vh-100">
    @include('aurora.layouts._nav')

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @include('aurora.layouts._footer')
    @include('aurora.layouts._script')
    @section('js')
    @show
</body>

</html>
