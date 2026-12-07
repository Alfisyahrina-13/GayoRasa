@extends('layouts.app')
@section('title', $item->{$c['title']}.' – GayoRasa')
@section('description', \Illuminate\Support\Str::limit(strip_tags($item->{$c['summary']}), 150))
@section('content')
<section class="relative h-[55vh] min-h-[22rem] overflow-hidden bg-cream">
    <div class="absolute inset-0">@include('partials.thumb', ['item' => $item, 'c' => $c, 'class' => 'h-full', 'hideTitle' => true])</div>
    <div class="absolute inset-0 bg-gradient-to-t from-coffee-dark/95 via-coffee-dark/40 to-transparent"></div>
    <div class="relative mx-auto flex h-full max-w-4xl flex-col justify-end px-4 pb-12 text-cream">
        <nav class="anim-rise text-sm text-cream/75" aria-label="Breadcrumb">
            <a class="underline" href="{{ route('home') }}">Beranda</a> /
            <a class="underline" href="{{ route('section.index', $c['path']) }}">{{ $c['label'] }}</a>
        </nav>
        <h1 class="anim-rise mt-3 font-display text-4xl font-bold leading-tight md:text-6xl" style="--d:.15s">{{ $item->{$c['title']} }}</h1>
        <div class="anim-rise mt-4 flex flex-wrap items-center gap-3 text-sm" style="--d:.3s">
            @if ($item->category ?? null)<span class="rounded-full bg-gold px-3 py-1 font-semibold text-coffee-dark">{{ $item->category->name }}</span>@endif
            @if ($c['key'] === 'articles')
                <span>{{ $item->published_at->translatedFormat('d F Y') }}@if($item->author) &middot; {{ $item->author->name }}@endif</span>
            @endif
            @if ($c['key'] === 'events')
                <span class="font-medium text-gold-soft">{{ $item->start_date->translatedFormat('d F Y') }}@if($item->end_date) – {{ $item->end_date->translatedFormat('d F Y') }}@endif</span>
            @endif
        </div>
    </div>
</section>

<article class="relative mx-auto -mt-8 max-w-4xl rounded-xl bg-white px-6 py-10 shadow-xl md:px-12">
    <p class="reveal max-w-prose text-lg leading-relaxed">{!! nl2br(e($item->{$c['summary']})) !!}</p>

    @if (! empty($c['meta']))
        <dl class="reveal mt-8 grid gap-4 rounded-lg border border-gold/50 bg-cream p-5 sm:grid-cols-2">
            @foreach ($c['meta'] as $field => $label)
                @if ($item->{$field})
                    <div><dt class="text-sm text-coffee/70">{{ $label }}</dt><dd class="font-semibold">{{ $item->{$field} }}</dd></div>
                @endif
            @endforeach
        </dl>
    @endif

    @foreach ($c['detail'] ?? [] as $field => $label)
        @if ($item->{$field})
            <section class="reveal mt-10">
                <h2 class="font-display text-2xl font-bold text-forest">{{ $label }}</h2>
                <span class="title-bar mt-2"></span>
                <div class="mt-4 max-w-prose leading-relaxed">{!! nl2br(e($item->{$field})) !!}</div>
            </section>
        @endif
    @endforeach

    <a href="{{ route('section.index', $c['path']) }}" class="group mt-10 inline-flex items-center gap-2 font-semibold text-forest">
        <span class="transition-transform group-hover:-translate-x-1" aria-hidden="true">&larr;</span> Kembali ke {{ strtolower($c['label']) }}
    </a>
</article>

@if ($related->isNotEmpty())
    <section class="mx-auto max-w-6xl px-4 pt-20">
        <h2 class="font-display text-3xl font-bold text-forest">{{ $c['label'] }} lainnya</h2>
        <span class="title-bar mt-3"></span>
        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($related as $item)
                <div class="reveal" style="--d:{{ $loop->index * 0.1 }}s">@include('partials.card', compact('c', 'item'))</div>
            @endforeach
        </div>
    </section>
@endif
@endsection
