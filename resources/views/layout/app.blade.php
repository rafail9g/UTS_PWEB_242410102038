<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Belajarku')</title>
    @include('layout.style')
</head>
<body>
    @if (!Request::is('/'))
        <x-navbar :username="$username ?? null" />
    @endif
    <main class="container my-4">
        @yield('content')
    </main>
    @if (!Request::is('/'))
        <x-footer />
    @endif
    @include('layout.script')
</body>
</html>
