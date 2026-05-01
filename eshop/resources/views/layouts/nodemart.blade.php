<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nodemart') — Electronics &amp; components</title>
    <script>
        (function () {
            try {
                var t = localStorage.getItem('nodemart-theme');
                if (t === 'dark' || t === 'light') document.documentElement.setAttribute('data-theme', t);
            } catch (e) {}
        })();
    </script>
    <link rel="stylesheet" href="{{ asset('css/nodemart.css') }}">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    @stack('head')
</head>
<body class="nm-body">
    <a class="nm-skip" href="#nm-main">Skip to content</a>
    <div class="nm-wrap">
        @include('store.partials.header')
        @include('store.partials.subnav')

        <main id="nm-main" class="nm-main">
            @if(session('success'))
                <div class="nm-flash nm-flash--success" role="status">{{ session('success') }}</div>
            @endif
            @if(session('info'))
                <div class="nm-flash nm-flash--info" role="status">{{ session('info') }}</div>
            @endif
            @if(session('msg') && !request()->routeIs('mylogin', 'admin.login'))
                <div class="nm-flash nm-flash--warn" role="alert">{{ session('msg') }}</div>
            @endif
            @yield('content')
        </main>

        @include('store.partials.store-footer')
    </div>

    <div id="nm-overlay" class="nm-overlay" aria-hidden="true"></div>
    <aside id="nm-drawer" class="nm-drawer" aria-label="Product categories">
        <div class="nm-drawer__head">
            <span>Categories</span>
            <button type="button" id="nm-menu-close" class="nm-drawer__close" aria-label="Close menu">&times;</button>
        </div>
        <ul class="nm-cat-list">
            @forelse(($categories ?? collect()) as $cat)
                <li>
                    <a href="{{ route('store.search', ['category' => $cat->cat_id]) }}">
                        <span>{{ $cat->cname }}</span>
                        <span class="nm-cat-chevron" aria-hidden="true"><i class="fas fa-chevron-right"></i></span>
                    </a>
                </li>
            @empty
                <li><span class="nm-empty" style="border:none;background:transparent;">No categories yet.</span></li>
            @endforelse
        </ul>
    </aside>

    <script src="{{ asset('js/nodemart.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
