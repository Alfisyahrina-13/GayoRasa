<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>@yield('title', 'Admin') – GayoRasa</title>
    <meta name="robots" content="noindex">
</head>
<body class="bg-cream text-coffee-dark antialiased">
<div class="flex min-h-screen flex-col lg:flex-row">
    <aside class="bg-forest-dark text-cream lg:w-64 lg:shrink-0">
        <div class="flex items-center justify-between px-5 py-4 lg:block">
            <a href="{{ route('admin.dashboard') }}" class="font-display text-2xl font-bold text-gold-soft">GayoRasa</a>
            <p class="hidden text-xs text-cream/60 lg:block">Panel admin</p>
        </div>
        <nav class="flex gap-1 overflow-x-auto px-3 pb-3 lg:block lg:space-y-1 lg:pb-6" aria-label="Menu admin">
            <a href="{{ route('admin.dashboard') }}" class="block whitespace-nowrap rounded px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-gold text-coffee-dark' : 'hover:bg-forest' }}">Dashboard</a>
            @foreach (config('gayorasa.resources') as $key => $r)
                <a href="{{ route('admin.resource.index', $key) }}" class="block whitespace-nowrap rounded px-3 py-2 text-sm font-medium {{ request()->is('admin/data/'.$key.'*') ? 'bg-gold text-coffee-dark' : 'hover:bg-forest' }}">{{ $r['label'] }}</a>
            @endforeach
            <a href="{{ route('home') }}" target="_blank" class="block whitespace-nowrap rounded px-3 py-2 text-sm hover:bg-forest">Lihat situs</a>
        </nav>
        <form method="POST" action="{{ route('admin.logout') }}" class="px-3 pb-4">
            @csrf
            <button class="w-full rounded border border-gold/60 px-3 py-2 text-sm text-gold-soft hover:bg-gold hover:text-coffee-dark">Keluar ({{ auth()->user()->name }})</button>
        </form>
    </aside>

    <main class="min-w-0 flex-1 p-5 lg:p-10">
        @if (session('success'))
            <div role="status" class="mb-6 rounded border border-forest/30 bg-forest/10 px-4 py-3 text-forest">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div role="alert" class="mb-6 rounded border border-red-300 bg-red-50 px-4 py-3 text-red-800">{{ session('error') }}</div>
        @endif
        @if ($errors->any() && ! request()->routeIs('admin.login'))
            <div role="alert" class="mb-6 rounded border border-red-300 bg-red-50 px-4 py-3 text-red-800">
                Data belum tersimpan. Periksa isian yang ditandai di bawah.
            </div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
