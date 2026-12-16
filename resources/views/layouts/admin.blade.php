<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Admin') | CAREGOFIRST LIMITED</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body>
    <aside class="sidebar">
        <h2 class="admin-brand"><img src="{{ asset('images/caregofirst-official-logo.webp') }}"
                alt="CAREGOFIRST official logo"><small>MEDICAL & HEALTHCARE SUPPLIES · CMS</small></h2><a
            href="{{ route('admin.dashboard') }}">▦ Dashboard</a><a href="{{ route('admin.products.index') }}">▣
            Products</a><a href="{{ route('admin.quotes.index') }}">▤ Quotations</a><a
            href="{{ route('admin.categories.index') }}">▤ Categories</a><a href="{{ route('admin.news.index') }}">▧
            News & Articles</a><a href="{{ route('admin.sliders.index') }}">▣ Homepage Sliders</a><a
            href="{{ route('admin.about.edit') }}">▣ About Us</a><a href="{{ route('admin.contact.edit') }}">☎ Contact
            Details</a><a href="{{ route('admin.messages.index') }}">✉ Messages</a><a
            href="{{ route('admin.settings.edit') }}">⚙ Website Settings</a>
        @if (session('caregofirst_admin_role') === 'admin')
            <a href="{{ route('admin.users.index') }}">♙ Admin Users</a>
        @endif
        <a href="{{ route('home') }}" target="_blank">↗ View website</a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button>Sign out</button></form>
    </aside>
    <main class="main">
        <header>CAREGOFIRST LIMITED Website Management <span>{{ session('caregofirst_admin_role', 'admin') }}</span>
        </header>
        <section class="content">
            @if (session('success'))
                <div class="success">{{ session('success') }}</div>
                @endif @if ($errors->any())
                    <div class="error">{{ $errors->first() }}</div>
                @endif @yield('content')
        </section>
    </main>
</body>

</html>
