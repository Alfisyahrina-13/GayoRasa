<a href="{{ route('section.show', [$c['path'], $item->slug]) }}" class="group card-hover relative block overflow-hidden rounded-xl {{ $class ?? 'aspect-[3/4]' }}">
    <div class="zoom absolute inset-0">@include('partials.thumb', ['item' => $item, 'c' => $c, 'class' => 'h-full', 'hideTitle' => true])</div>
    <div class="absolute inset-0 bg-gradient-to-t from-coffee-dark/90 via-coffee-dark/25 to-transparent"></div>
    <div class="absolute inset-x-0 bottom-0 p-5 text-cream">
        @if ($item->category ?? null)<span class="rounded-full bg-gold px-2.5 py-0.5 text-xs font-semibold text-coffee-dark">{{ $item->category->name }}</span>@endif
        <h3 class="mt-2 font-display text-2xl font-bold leading-tight">{{ $item->{$c['title']} }}</h3>
        @if ($c['key'] === 'destinations')<p class="mt-1 text-sm text-cream/80">{{ $item->location }}</p>
        @else<p class="mt-1 line-clamp-2 text-sm text-cream/80">{{ strip_tags($item->{$c['summary']}) }}</p>@endif
    </div>
</a>
