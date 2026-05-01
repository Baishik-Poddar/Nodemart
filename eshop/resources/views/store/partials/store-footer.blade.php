<footer class="nm-store-footer">
    <p class="mb-0">&copy; {{ date('Y') }} Nodemart. <a href="{{ route('store.home') }}">Home</a>
        @guest
            · <a href="{{ route('mylogin') }}">Account login</a>
        @endguest
        @auth
            @if(Auth::user()->is_admin)
                · <a href="{{ route('display_home') }}">Dashboard</a>
            @endif
        @endauth
        · <a href="{{ route('admin.login') }}">Staff login</a>
    </p>
</footer>
