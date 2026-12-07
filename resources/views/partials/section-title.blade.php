<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <h2 class="font-display text-3xl font-bold md:text-4xl {{ ($dark ?? false) ? 'text-gold-soft' : 'text-forest' }}">{{ $title }}</h2>
        <span class="title-bar mt-3"></span>
        @if (! empty($sub))<p class="mt-3 max-w-xl {{ ($dark ?? false) ? 'text-cream/80' : 'text-coffee/80' }}">{{ $sub }}</p>@endif
    </div>
    <a href="{{ $link }}" class="group inline-flex items-center gap-2 text-sm font-semibold {{ ($dark ?? false) ? 'text-gold-soft' : 'text-forest' }}">
        Lihat semua <span class="transition-transform group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
    </a>
</div>
