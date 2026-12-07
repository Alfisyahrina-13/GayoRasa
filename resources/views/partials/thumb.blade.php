@if ($item->image_url)
    <img src="{{ $item->image_url }}" alt="{{ $item->{$c['title']} }}" loading="lazy" class="w-full object-cover {{ $class ?? 'h-48' }}">
@else
    @php $p = [['bg-forest', 'kerawang-bg', 'text-gold-soft'], ['bg-coffee', 'kerawang-bg', 'text-gold-soft'], ['bg-gold', 'kw-dark', 'text-forest-dark'], ['bg-forest-dark', 'kerawang-bg', 'text-gold-soft']][$item->id % 4]; @endphp
    <div class="ph relative flex w-full items-center justify-center {{ $p[0] }} {{ $p[1] }} {{ $class ?? 'h-48' }}">
        @unless ($hideTitle ?? false)
            <span class="px-4 text-center font-display text-2xl font-bold {{ $p[2] }}">{{ $item->{$c['title']} }}</span>
        @endunless
    </div>
@endif
