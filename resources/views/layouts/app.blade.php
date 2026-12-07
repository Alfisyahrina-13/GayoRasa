<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    @include('partials.head')
    <title>@yield('title', 'GayoRasa – Eksplorasi Kuliner dan Warisan Budaya Gayo')</title>
    <meta name="description" content="@yield('description', 'Platform digital untuk mengenal kuliner, budaya, wisata, dan kerajinan masyarakat Gayo, Aceh Tengah.')">
</head>
<body class="bg-cream text-coffee-dark antialiased">
@php
    $menu = [
        ['Beranda', route('home'), request()->routeIs('home')],
        ['Kuliner', route('section.index', 'kuliner'), request()->is('kuliner*')],
        ['Budaya', route('section.index', 'budaya'), request()->is('budaya*')],
        ['Wisata', route('section.index', 'wisata'), request()->is('wisata*')],
        ['Kerajinan', route('section.index', 'kerajinan'), request()->is('kerajinan*')],
        ['Artikel', route('section.index', 'artikel'), request()->is('artikel*')],
        ['Agenda', route('section.index', 'agenda'), request()->is('agenda*')],
        ['Tentang Kami', route('about'), request()->routeIs('about')],
    ];
@endphp
<header id="siteHeader" class="sticky top-0 z-40 h-16 bg-forest-dark/95 text-cream backdrop-blur transition-all duration-300 md:h-[72px]">
    <div id="progress" class="absolute bottom-0 left-0 h-0.5 w-0 bg-gold"></div>
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 transition-all duration-300 md:h-[72px]" id="navInner">
        <a href="{{ route('home') }}" class="font-display text-2xl font-bold tracking-tight text-gold-soft">GayoRasa</a>
        <button id="navToggle" class="rounded p-2 lg:hidden" aria-label="Buka menu" aria-expanded="false">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <nav class="hidden items-center gap-1 lg:flex" aria-label="Menu utama">
            @foreach ($menu as [$label, $url, $active])
                <a href="{{ $url }}" class="nav-link rounded px-3 py-2 text-sm font-medium {{ $active ? 'bg-gold text-coffee-dark' : 'hover:text-gold-soft' }}">{{ $label }}</a>
            @endforeach
        </nav>
    </div>
    <nav id="navMobile" class="hidden border-t border-forest px-4 pb-3 lg:hidden" aria-label="Menu seluler">
        @foreach ($menu as [$label, $url, $active])
            <a href="{{ $url }}" class="block rounded px-3 py-2 text-sm font-medium {{ $active ? 'bg-gold text-coffee-dark' : '' }}">{{ $label }}</a>
        @endforeach
    </nav>
</header>

<main>@yield('content')</main>

<footer class="kerawang-bg mt-24 bg-coffee-dark text-cream">
    <div class="bg-coffee-dark/90">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-14 md:grid-cols-3">
            <div>
                <p class="font-display text-3xl font-bold text-gold-soft">GayoRasa</p>
                <p class="mt-3 text-sm leading-relaxed text-cream/80">Eksplorasi kuliner dan warisan budaya Gayo, Kabupaten Aceh Tengah, Provinsi Aceh.</p>
            </div>
            <div>
                <p class="font-semibold">Jelajahi</p>
                <ul class="mt-3 grid grid-cols-2 gap-1 text-sm text-cream/80">
                    @foreach (array_slice($menu, 1, 6) as [$label, $url])
                        <li><a class="hover:text-forest" href="{{ $url }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <p class="font-semibold">Pengelola</p>
                <a href="{{ route('admin.login') }}" class="mt-3 inline-block rounded border border-gold px-4 py-2 text-sm text-gold-soft transition hover:bg-gold hover:text-coffee-dark">Masuk admin</a>
            </div>
        </div>
        <p class="border-t border-white/10 py-4 text-center text-xs text-cream/60">&copy; {{ date('Y') }} GayoRasa. Semua hak dilindungi.</p>
    </div>
</footer>

<script>
(function () {
    const t = document.getElementById('navToggle'), m = document.getElementById('navMobile');
    t.addEventListener('click', () => { m.classList.toggle('hidden'); t.setAttribute('aria-expanded', !m.classList.contains('hidden')); });

    // Header mengecil + progress bar saat scroll
    const h = document.getElementById('siteHeader'), inner = document.getElementById('navInner'), bar = document.getElementById('progress');
    const onScroll = () => {
        const y = window.scrollY, max = document.documentElement.scrollHeight - innerHeight;
        h.classList.toggle('shadow-lg', y > 40);
        bar.style.width = (max > 0 ? (y / max) * 100 : 0) + '%';
    };
    addEventListener('scroll', onScroll, { passive: true }); onScroll();

    // Muncul saat di-scroll
    const els = document.querySelectorAll('.reveal, .title-bar');
    if (!('IntersectionObserver' in window)) { els.forEach(e => e.classList.add('in')); }
    else {
        const io = new IntersectionObserver((es) => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }), { threshold: .12 });
        els.forEach(e => io.observe(e));
    }

    // Hitung naik
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    document.querySelectorAll('[data-count]').forEach(el => {
        const target = +el.dataset.count;
        if (reduce || !('IntersectionObserver' in window)) { el.textContent = target; return; }
        new IntersectionObserver(([e], o) => {
            if (!e.isIntersecting) return; o.disconnect();
            const start = performance.now(), dur = 1400;
            const tick = n => { const p = Math.min((n - start) / dur, 1); el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(tick); };
            requestAnimationFrame(tick);
        }, { threshold: .6 }).observe(el);
    });
})();
</script>
</body>
</html>
