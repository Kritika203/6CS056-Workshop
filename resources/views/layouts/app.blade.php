<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Training Institute')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .search-controls, .pagination-controls { display: flex; align-items: center; gap: .5rem; margin: 1rem 0; }
        .search-controls input { min-width: 16rem; padding: .4rem; }
        .pagination-controls button { padding: .35rem .7rem; }
        .pagination-controls button:disabled { opacity: .55; }
        [role="status"], [role="alert"] { margin: .75rem 0; }
    </style>
</head>
<body>
    <x-navbar />

    <hr>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @yield('content')
</body>
</html>
