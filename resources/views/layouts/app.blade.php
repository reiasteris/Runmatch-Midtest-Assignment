<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'RunMatch') · RunMatch</title>
    <meta name="description" content="RunMatch helps you find running shoes that fit your running style, preferences and budget.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/runmatch.css') }}" rel="stylesheet">
</head>
<body>
<a class="rm-skip" href="#main">Skip to content</a>

<nav class="navbar navbar-expand-lg navbar-dark rm-nav" aria-label="Main">
    <div class="container">
        <a class="rm-brand" href="{{ route('home') }}">
            <span class="rm-brand-mark"><x-icon name="logo" :size="17" /></span>
            <span>Run<b>Match</b></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Open menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                @auth
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link @if (request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}">Overview</a></li>
                        <li class="nav-item"><a class="nav-link @if (request()->routeIs('admin.shoes.*')) active @endif" href="{{ route('admin.shoes.index') }}">Manage shoes</a></li>
                        <li class="nav-item"><a class="nav-link @if (request()->routeIs('admin.brands.*')) active @endif" href="{{ route('admin.brands.index') }}">Brands</a></li>
                        <li class="nav-item"><a class="nav-link @if (request()->routeIs('shoes.*')) active @endif" href="{{ route('shoes.index') }}">Catalog</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link @if (request()->routeIs('dashboard')) active @endif" href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link @if (request()->routeIs('shoes.*')) active @endif" href="{{ route('shoes.index') }}">Shoes</a></li>
                        <li class="nav-item"><a class="nav-link @if (request()->routeIs('preferences.*')) active @endif" href="{{ route('preferences.index') }}">My profiles</a></li>
                        <li class="nav-item"><a class="nav-link @if (request()->routeIs('recommendations.*')) active @endif" href="{{ route('recommendations.index') }}">History</a></li>
                    @endif
                @else
                    <li class="nav-item"><a class="nav-link @if (request()->routeIs('shoes.*')) active @endif" href="{{ route('shoes.index') }}">Shoes</a></li>
                @endauth
            </ul>
            <div class="d-flex align-items-lg-center flex-column flex-lg-row gap-2 gap-lg-3 rm-nav-actions">
                @auth
                    <span class="rm-user">
                        <span class="rm-avatar" aria-hidden="true">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        {{ auth()->user()->name }}
                        @if (auth()->user()->isAdmin())<span class="rm-tag-admin">Admin</span>@endif
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rm-btn rm-btn-light rm-btn-sm">Log out</button>
                    </form>
                @else
                    <a class="nav-link text-white-50" href="{{ route('login') }}">Log in</a>
                    <a class="rm-btn rm-btn-primary rm-btn-sm" href="{{ route('register') }}">Get started</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main id="main" class="rm-main container">
    @if (session('success'))
        <div class="rm-alert rm-alert--success" role="status"><x-icon name="check" /><div>{{ session('success') }}</div></div>
    @endif
    @if (session('error'))
        <div class="rm-alert rm-alert--error" role="alert"><x-icon name="alert" /><div>{{ session('error') }}</div></div>
    @endif

    @yield('content')
</main>

<footer class="rm-footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <a class="rm-brand" href="{{ route('home') }}"><span class="rm-brand-mark"><x-icon name="logo" :size="15" /></span><span>Run<b>Match</b></span></a>
            <div class="mt-2">Find your next running companion.</div>
        </div>
        <div class="rm-footer-links">
            <a href="{{ route('shoes.index') }}">Browse shoes</a>
            @auth
                @unless (auth()->user()->isAdmin())
                    <a href="{{ route('preferences.create') }}">Find my shoes</a>
                @endunless
            @else
                <a href="{{ route('register') }}">Create an account</a>
            @endauth
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Forms marked data-loading show a busy button once submitted, so people don't double-click.
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form.matches || !form.matches('[data-loading]')) return;
        var btn = e.submitter || form.querySelector('button');
        if (!btn) return;
        btn.classList.add('is-loading');
        btn.setAttribute('aria-busy', 'true');
    });
    // Coming back with the browser's back button should not leave a button stuck in "busy".
    window.addEventListener('pageshow', function () {
        document.querySelectorAll('.is-loading').forEach(function (b) { b.classList.remove('is-loading'); b.removeAttribute('aria-busy'); });
    });
</script>
@stack('scripts')
</body>
</html>
