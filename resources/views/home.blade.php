@extends('layouts.app')
@section('content')

@php
    $heroSlides = collect($featured)->flatMap(fn ($items) => $items)->pluck('image_url')->filter()->unique()->take(5)->values();
@endphp

{{-- ========== HERO ========== --}}
<section class="hero relative isolate flex h-[520px] items-center overflow-hidden bg-forest-dark text-cream md:h-[600px]">
    @if ($heroSlides->isNotEmpty())
        <div class="hero-slides absolute inset-0" aria-hidden="true">
            @foreach ($heroSlides as $image)
                <img src="{{ $image }}" alt="" class="hero-slide" style="--hero-duration: {{ $heroSlides->count() * 6 }}s; --hero-delay: {{ $loop->index * 6 }}s">
            @endforeach
        </div>
    @else
        <svg class="absolute inset-0 h-full w-full" viewBox="0 0 1440 720" preserveAspectRatio="xMidYMid slice" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="hero-sky" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#285b45"/><stop offset="1" stop-color="#143225"/></linearGradient>
            </defs>
            <path fill="url(#hero-sky)" d="M0 0h1440v720H0z"/>
            <circle class="sun-float" cx="1130" cy="170" r="72" fill="#C9A24B" fill-opacity=".72"/>
            <g class="cloud-drift" fill="#F6EFE0" fill-opacity=".38">
                <path d="M140 183c0-23 19-42 42-42 7-28 31-47 60-41 19 4 33 18 38 38 25 0 44 20 44 45H140Z"/>
                <path d="M885 265c0-18 15-33 33-33 5-22 25-37 47-32 15 3 26 14 30 30 19 0 35 16 35 35H885Z" style="animation-delay:-4s"/>
            </g>
            <path fill="#E6D3A3" fill-opacity=".72" d="m0 470 265-247 183 164 249-266 251 263 191-143 301 209v270H0z"/>
            <path fill="#1F4D3A" d="m0 523 245-175 183 128 259-185 244 189 210-134 299 159v215H0z"/>
            <path fill="#8CB7A4" d="M0 520c175-30 260 40 410 21 147-19 267-68 423-37 166 32 278 38 607-8v224H0z"/>
            <path d="M0 568c147-25 242 24 390 10 165-15 272-59 431-31 171 30 311 31 619-10" stroke="#F6EFE0" stroke-opacity=".55" stroke-width="7" stroke-linecap="round"/>
            <path class="lake-ripple" d="M240 624c113-20 190 12 300 0 113-13 194-35 311-15" stroke="#F6EFE0" stroke-opacity=".65" stroke-width="5" stroke-linecap="round"/>
            <path class="lake-ripple" d="M800 665c86-14 145 8 218-3 72-10 115-19 185-8" stroke="#F6EFE0" stroke-opacity=".55" stroke-width="4" stroke-linecap="round" style="animation-delay:.7s"/>
        </svg>
    @endif
    <div class="hero-shade absolute inset-0" aria-hidden="true"></div>
    <div class="kerawang-bg kerawang-drift absolute inset-0 opacity-[.12]" aria-hidden="true"></div>
    @if ($heroSlides->isNotEmpty())
        <span class="absolute bottom-3 right-4 z-10 rounded bg-coffee-dark/80 px-2 py-1 text-xs text-cream">Foto ilustrasi</span>
    @endif

    <div class="relative mx-auto w-full max-w-5xl px-4 py-24 text-center md:py-32">
        <div>
            <p class="anim-rise inline-block rounded-full border border-gold/60 px-4 py-1.5 text-sm text-gold-soft" style="--d:.1s">Aceh Tengah, dataran tinggi Gayo</p>
            <h1 class="mt-6 font-display text-4xl font-bold leading-[1.1] md:text-6xl lg:text-7xl">
                <span class="anim-rise block" style="--d:.25s">Mengenal Gayo,</span>
                <span class="anim-rise block" style="--d:.45s">Menjelajahi Rasa,</span>
                <span class="anim-rise block" style="--d:.65s">Melestarikan Budaya.</span>
            </h1>
            <p class="anim-rise mx-auto mt-6 max-w-3xl text-lg leading-relaxed text-cream/85 md:text-xl" style="--d:.9s">GayoRasa memperkenalkan kuliner, tradisi, kerajinan, dan keindahan alam Gayo, dari tepian Danau Laut Tawar sampai kebun kopi di dataran tinggi Aceh Tengah.</p>
            <div class="anim-rise mt-8 flex flex-wrap justify-center gap-3" style="--d:1.1s">
                <a href="{{ route('section.index', 'kuliner') }}" class="rounded bg-gold px-7 py-3.5 font-semibold text-coffee-dark transition hover:-translate-y-0.5 hover:bg-gold-soft hover:shadow-lg">Jelajahi Sekarang</a>
                <a href="{{ route('section.index', 'budaya') }}" class="rounded border border-gold-soft px-7 py-3.5 font-semibold text-gold-soft transition hover:-translate-y-0.5 hover:bg-forest">Kenali Budaya Gayo</a>
            </div>
        </div>
    </div>
</section>

{{-- ========== STATISTIK ========== --}}
<section class="bg-gold text-coffee-dark">
    <div class="mx-auto grid max-w-6xl grid-cols-2 gap-6 px-4 py-8 md:grid-cols-4">
        @foreach ([['culinary', 'Kuliner'], ['cultures', 'Budaya'], ['destinations', 'Destinasi'], ['crafts', 'Kerajinan']] as [$k, $l])
            <div>
                <p class="font-display text-4xl font-bold" data-count="{{ $counts[$k] }}">{{ $counts[$k] }}</p>
                <p class="text-sm font-medium">{{ $l }} terdokumentasi</p>
            </div>
        @endforeach
    </div>
</section>

{{-- ========== MARQUEE ========== --}}
@if ($marquee->isNotEmpty())
<div class="marquee overflow-hidden bg-forest-dark py-4 text-gold-soft" aria-hidden="true">
    <div class="marquee-track flex w-max">
        @for ($i = 0; $i < 2; $i++)
            <div class="flex shrink-0 items-center gap-8 pr-8">
                @foreach ($marquee as $n)
                    <span class="whitespace-nowrap font-display text-xl">{{ $n }}</span>
                    <svg class="h-3 w-3 shrink-0" viewBox="0 0 12 12" fill="#C9A24B"><path d="M6 0l6 6-6 6-6-6z"/></svg>
                @endforeach
            </div>
        @endfor
    </div>
</div>
@endif

{{-- ========== KULINER (feature + daftar) ========== --}}
@php $c = $res['culinary'] + ['key' => 'culinary']; $list = $featured['culinary']; @endphp
<section class="mx-auto max-w-6xl px-4 pt-20">
    @include('partials.section-title', ['title' => 'Kuliner Populer', 'sub' => 'Cita rasa yang diwariskan dari dapur masyarakat Gayo.', 'link' => route('section.index', 'kuliner')])
    @if ($list->isEmpty())
        <p class="mt-8 rounded border border-dashed border-coffee/30 p-6 text-center text-coffee/70">Data belum tersedia.</p>
    @else
        <div class="mt-8 grid gap-5 lg:grid-cols-5">
            <div class="reveal lg:col-span-3">
                @include('partials.card-feature', ['c' => $c, 'item' => $list->first(), 'class' => 'h-full min-h-[24rem]'])
            </div>
            <div class="space-y-5 lg:col-span-2">
                @foreach ($list->slice(1) as $item)
                    <div class="reveal" style="--d:{{ $loop->index * 0.12 }}s">@include('partials.card-row', ['c' => $c, 'item' => $item])</div>
                @endforeach
            </div>
        </div>
    @endif
</section>

{{-- ========== BUDAYA (pita gelap) ========== --}}
@php $c = $res['cultures'] + ['key' => 'cultures']; @endphp
<section class="relative mt-24 overflow-hidden bg-forest-dark py-20 text-cream">
    <div class="kerawang-bg kerawang-drift absolute inset-0 opacity-10" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-6xl px-4">
        @include('partials.section-title', ['dark' => true, 'title' => 'Budaya Unggulan', 'sub' => 'Tarian, seni tutur, dan tradisi yang masih hidup.', 'link' => route('section.index', 'budaya')])
        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($featured['cultures'] as $item)
                <div class="reveal" style="--d:{{ $loop->index * 0.1 }}s">@include('partials.card-feature', ['c' => $c, 'item' => $item])</div>
            @empty
                <p class="col-span-full text-center text-cream/70">Data belum tersedia.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- ========== WISATA (geser horizontal) ========== --}}
@php $c = $res['destinations'] + ['key' => 'destinations']; @endphp
<section class="mx-auto max-w-6xl px-4 pt-24">
    @include('partials.section-title', ['title' => 'Destinasi Wisata', 'sub' => 'Danau, bukit, gua, dan kebun di Aceh Tengah. Geser untuk melihat lainnya.', 'link' => route('section.index', 'wisata')])
    <div class="-mx-4 mt-8 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-4">
        @forelse ($featured['destinations'] as $item)
            <div class="reveal w-72 shrink-0 snap-start sm:w-80" style="--d:{{ $loop->index * 0.08 }}s">@include('partials.card-feature', ['c' => $c, 'item' => $item, 'class' => 'aspect-[4/5]'])</div>
        @empty
            <p class="text-coffee/70">Data belum tersedia.</p>
        @endforelse
    </div>
</section>

{{-- ========== KERAJINAN ========== --}}
@php $c = $res['crafts'] + ['key' => 'crafts']; @endphp
<section class="mx-auto max-w-6xl px-4 pt-20">
    @include('partials.section-title', ['title' => 'Kerajinan Khas Gayo', 'sub' => 'Karya pengrajin dan UMKM lokal.', 'link' => route('section.index', 'kerajinan')])
    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @forelse ($featured['crafts'] as $item)
            <div class="reveal" style="--d:{{ $loop->index * 0.1 }}s">@include('partials.card', ['c' => $c, 'item' => $item])</div>
        @empty
            <p class="col-span-full text-center text-coffee/70">Data belum tersedia.</p>
        @endforelse
    </div>
</section>

{{-- ========== ARTIKEL + AGENDA ========== --}}
<section class="mx-auto grid max-w-6xl gap-12 px-4 pt-24 lg:grid-cols-3">
    @php $c = $res['articles'] + ['key' => 'articles']; @endphp
    <div class="lg:col-span-2">
        @include('partials.section-title', ['title' => 'Artikel Terbaru', 'link' => route('section.index', 'artikel')])
        <div class="mt-8 space-y-5">
            @forelse ($articles as $item)
                <div class="reveal" style="--d:{{ $loop->index * 0.1 }}s">@include('partials.card-row', ['c' => $c, 'item' => $item])</div>
            @empty
                <p class="text-coffee/70">Belum ada artikel.</p>
            @endforelse
        </div>
    </div>

    <div>
        @include('partials.section-title', ['title' => 'Agenda Budaya', 'link' => route('section.index', 'agenda')])
        <div class="mt-8 space-y-4">
            @forelse ($events as $e)
                <a href="{{ route('section.show', ['agenda', $e->slug]) }}" class="reveal group card-hover flex gap-4 rounded-xl border border-coffee/15 bg-white p-4 hover:border-gold" style="--d:{{ $loop->index * 0.1 }}s">
                    <div class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded-lg bg-forest text-cream transition-colors group-hover:bg-gold group-hover:text-coffee-dark">
                        <span class="font-display text-2xl font-bold leading-none">{{ $e->start_date->format('d') }}</span>
                        <span class="text-xs">{{ $e->start_date->translatedFormat('M') }}</span>
                    </div>
                    <div>
                        <h3 class="font-display text-lg font-bold leading-snug">{{ $e->name }}</h3>
                        <p class="mt-1 text-sm text-coffee/70">{{ $e->location }}</p>
                    </div>
                </a>
            @empty
                <p class="text-coffee/70">Belum ada agenda.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
