<a href="{{ route('section.show', [$c['path'], $item->slug]) }}" class="group card-hover block h-full overflow-hidden rounded-xl border border-coffee/15 bg-white hover:border-gold">
    <div class="zoom overflow-hidden">@include('partials.thumb', ['item' => $item, 'c' => $c])</div>
    <div class="p-5">
        @if ($item->category ?? null)
            <span class="rounded-full bg-cream-deep px-2.5 py-0.5 text-xs font-medium text-coffee">{{ $item->category->name }}</span>
        @endif
        @if ($c['key'] === 'events')
            <p class="mt-2 text-sm font-medium text-forest">{{ $item->start_date->translatedFormat('d F Y') }}</p>
        @endif
        <h3 class="mt-2 font-display text-xl font-bold text-coffee-dark transition-colors group-hover:text-forest">{{ $item->{$c['title']} }}</h3>
        <p class="mt-1 text-sm leading-relaxed text-coffee/80">{{ \Illuminate\Support\Str::limit(strip_tags($item->{$c['summary']}), 110) }}</p>
        @if ($c['key'] === 'crafts' && $item->artisan_name)
            <p class="mt-3 text-xs text-coffee/70">Oleh {{ $item->artisan_name }}</p>
        @elseif ($c['key'] === 'destinations')
            <p class="mt-3 text-xs text-coffee/70">{{ $item->location }}</p>
        @endif
    </div>
</a>
