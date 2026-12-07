<a href="{{ route('section.show', [$c['path'], $item->slug]) }}" class="group card-hover flex overflow-hidden rounded-xl border border-coffee/15 bg-white hover:border-gold">
    <div class="zoom w-32 shrink-0 overflow-hidden sm:w-44">@include('partials.thumb', ['item' => $item, 'c' => $c, 'class' => 'h-full min-h-[8rem]', 'hideTitle' => true])</div>
    <div class="p-4">
        @if ($item->category ?? null)<span class="rounded-full bg-cream-deep px-2.5 py-0.5 text-xs font-medium text-coffee">{{ $item->category->name }}</span>@endif
        <h3 class="mt-2 font-display text-lg font-bold leading-snug text-coffee-dark transition-colors group-hover:text-forest">{{ $item->{$c['title']} }}</h3>
        <p class="mt-1 line-clamp-2 text-sm text-coffee/80">{{ strip_tags($item->{$c['summary']}) }}</p>
    </div>
</a>
