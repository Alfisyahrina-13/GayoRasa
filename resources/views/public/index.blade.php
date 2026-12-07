@extends('layouts.app')
@section('title', $c['label'].' Gayo – GayoRasa')
@section('content')
<section class="relative overflow-hidden bg-forest-dark">
    <div class="kerawang-bg kerawang-drift absolute inset-0 opacity-20" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-6xl px-4 py-14">
        <h1 class="anim-rise font-display text-4xl font-bold text-gold-soft md:text-5xl">{{ $c['label'] }} Gayo</h1>
        <p class="anim-rise mt-2 text-cream/80" style="--d:.15s">{{ $items->total() }} {{ strtolower($c['label']) }} ditemukan</p>
        <form method="GET" class="anim-rise mt-6 flex flex-col gap-3 sm:flex-row" style="--d:.3s" role="search">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari {{ strtolower($c['label']) }}…"
                   class="w-full rounded border-0 bg-cream px-4 py-3 text-coffee-dark sm:max-w-md" aria-label="Kata kunci pencarian">
            @if ($categories->isNotEmpty())
                <select name="category" class="rounded border-0 bg-cream px-4 py-3 text-coffee-dark" aria-label="Filter kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            @endif
            <button class="rounded bg-gold px-6 py-3 font-semibold text-coffee-dark transition hover:bg-gold-soft">Cari</button>
            @if (request()->hasAny(['q', 'category']))
                <a href="{{ route('section.index', $c['path']) }}" class="self-center text-sm text-cream underline">Hapus filter</a>
            @endif
        </form>
    </div>
</section>

<section class="mx-auto max-w-6xl px-4 pt-10">
    @if ($items->isEmpty())
        <div class="rounded-xl border border-dashed border-coffee/30 p-10 text-center">
            <p class="font-display text-xl">Tidak ada hasil.</p>
            <p class="mt-1 text-coffee/70">Coba kata kunci lain atau hapus filter kategori.</p>
        </div>
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($items as $item)
                <div class="reveal" style="--d:{{ ($loop->index % 3) * 0.1 }}s">@include('partials.card', compact('c', 'item'))</div>
            @endforeach
        </div>
        <div class="mt-8">{{ $items->links() }}</div>
    @endif
</section>
@endsection
