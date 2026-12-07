<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600&family=Fraunces:opsz,wght@9..144,500;9..144,700&display=swap" rel="stylesheet">
<script>document.documentElement.classList.add('js')</script>
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = { theme: { extend: {
  colors: {
    forest: { DEFAULT: '#1F4D3A', dark: '#143225' },
    cream: { DEFAULT: '#F6EFE0', deep: '#EADFC6' },
    coffee: { DEFAULT: '#5A3A27', dark: '#2B1D14' },
    gold: { DEFAULT: '#C9A24B', soft: '#E6D3A3' }
  },
  fontFamily: { display: ['Fraunces', 'Georgia', 'serif'], sans: ['Figtree', 'system-ui', 'sans-serif'] }
}}}
</script>
<style>
  body { font-family: 'Figtree', system-ui, sans-serif; }
  :focus-visible { outline: 3px solid #C9A24B; outline-offset: 2px; }

  #siteHeader { border-bottom: 1px solid rgba(230, 211, 163, .08); }
  #navInner { padding-left: 24px; padding-right: 24px; }
  @media (min-width: 768px) {
    #navInner { padding-left: 32px; padding-right: 32px; }
  }

  .hero { isolation: isolate; }
  .hero .hero-slide { object-position: center 58%; }
  .hero > .relative { max-width: 1024px; }
  .hero h1 { text-wrap: balance; }

  @media (max-width: 767px) {
    .hero > .relative { align-items: flex-start; padding-top: 60px; padding-bottom: 48px; text-align: left; }
    .hero h1 { max-width: 340px; margin-top: 20px; font-size: 34px; line-height: 1.22; text-align: left; }
    .hero h1 span { display: inline; }
    .hero h1 span::after { content: ' '; }
    .hero > .relative > div > p { display: block; margin-top: 0; }
    .hero > .relative > div > p + h1 + p { max-width: 320px; text-align: left; }
    .hero > .relative > div > div { justify-content: flex-start; }
  }

  /* Motif kerawang (emas dan hijau) */
  .kerawang-bg {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48' fill='none' stroke='%23C9A24B' stroke-opacity='.55' stroke-width='1.2'%3E%3Cpath d='M24 4 44 24 24 44 4 24Z'/%3E%3Cpath d='M24 14 34 24 24 34 14 24Z'/%3E%3Cpath d='M24 0v4M24 44v4M0 24h4M44 24h4'/%3E%3C/svg%3E");
    background-size: 48px 48px;
  }
  .kw-dark {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48' fill='none' stroke='%23143225' stroke-opacity='.45' stroke-width='1.2'%3E%3Cpath d='M24 4 44 24 24 44 4 24Z'/%3E%3Cpath d='M24 14 34 24 24 34 14 24Z'/%3E%3Cpath d='M24 0v4M24 44v4M0 24h4M44 24h4'/%3E%3C/svg%3E");
    background-size: 48px 48px;
  }

  /* Animasi */
  @@keyframes rise { from { opacity: 0; transform: translateY(32px) } to { opacity: 1; transform: none } }
  @@keyframes draw { to { stroke-dashoffset: 0 } }
  @@keyframes spin-slow { to { transform: rotate(360deg) } }
  @@keyframes drift { to { background-position: 96px 96px } }
  @@keyframes floaty { 0%, 100% { transform: translateY(0) } 50% { transform: translateY(-16px) } }
  @@keyframes pulse-gold { 0%, 100% { opacity: .5; transform: scale(1) } 50% { opacity: 1; transform: scale(1.25) } }
  @@keyframes marquee { to { transform: translateX(-50%) } }
  @@keyframes sun-float { 0%, 100% { transform: translateY(0) } 50% { transform: translateY(-10px) } }
  @@keyframes cloud-drift { from { transform: translateX(-12px) } to { transform: translateX(12px) } }
  @@keyframes lake-ripple { 0%, 100% { transform: scaleX(.85); opacity: .35 } 50% { transform: scaleX(1.08); opacity: .7 } }
  @@keyframes leaf-sway { 0%, 100% { transform: rotate(-4deg) } 50% { transform: rotate(5deg) } }
  @@keyframes hero-cycle { 0%, 100% { opacity: 0 } 4%, 29% { opacity: 1 } 33% { opacity: 0 } }
  @@keyframes hero-zoom { from { transform: scale(1.04) } to { transform: scale(1.12) } }

  .anim-rise { opacity: 0; animation: rise 1s cubic-bezier(.2,.7,.2,1) forwards; animation-delay: var(--d, 0s); }
  .kerawang-drift { animation: drift 50s linear infinite; }
  .draw path { stroke-dasharray: 1; stroke-dashoffset: 1; animation: draw 2.2s cubic-bezier(.4,0,.2,1) forwards; animation-delay: var(--d, 0s); }
  .spin-slow { transform-box: fill-box; transform-origin: center; animation: spin-slow 60s linear infinite; }
  .floaty { animation: floaty 6s ease-in-out infinite; animation-delay: var(--d, 0s); }
  .pulse-gold { transform-box: fill-box; transform-origin: center; animation: pulse-gold 3s ease-in-out infinite; }
  .marquee-track { animation: marquee 50s linear infinite; }
  .marquee:hover .marquee-track { animation-play-state: paused; }
  .sun-float { transform-origin: center; animation: sun-float 4s ease-in-out infinite; }
  .cloud-drift { animation: cloud-drift 9s ease-in-out infinite alternate; }
  .lake-ripple { transform-box: fill-box; transform-origin: center; animation: lake-ripple 4s ease-in-out infinite; }
  .leaf-sway { transform-box: fill-box; transform-origin: bottom center; animation: leaf-sway 3s ease-in-out infinite; }
  .hero-shade { background: linear-gradient(180deg, rgba(20,50,37,.58), rgba(20,50,37,.78)); }
  .hero-slide { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0; animation: hero-cycle var(--hero-duration) linear infinite, hero-zoom var(--hero-duration) ease-in-out infinite; animation-delay: var(--hero-delay); }

  .js .reveal { opacity: 0; transform: translateY(26px); transition: opacity .8s ease, transform .8s cubic-bezier(.2,.7,.2,1); transition-delay: var(--d, 0s); }
  .js .reveal.in { opacity: 1; transform: none; }
  .title-bar { display: block; height: 3px; width: 0; background: #C9A24B; transition: width .9s cubic-bezier(.2,.7,.2,1) .2s; }
  .in .title-bar, .title-bar.in { width: 3.5rem; }

  .card-hover { transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease; }
  .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 32px -14px rgba(43,29,20,.4); }
  .zoom img, .zoom .ph { transition: transform .8s cubic-bezier(.2,.7,.2,1); }
  .group:hover .zoom img, .group:hover .zoom .ph { transform: scale(1.08); }

  .nav-link { position: relative; }
  .nav-link::after { content: ''; position: absolute; left: .75rem; right: .75rem; bottom: .25rem; height: 2px; background: #C9A24B; transform: scaleX(0); transform-origin: left; transition: transform .3s ease; }
  .nav-link:hover::after { transform: scaleX(1); }

  @@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after { animation: none !important; transition: none !important; }
    .anim-rise, .js .reveal { opacity: 1 !important; transform: none !important; }
    .draw path { stroke-dashoffset: 0 !important; }
    .title-bar { width: 3.5rem; }
    .hero-slide { opacity: 0; }
    .hero-slide:first-child { opacity: 1; }
  }
</style>
