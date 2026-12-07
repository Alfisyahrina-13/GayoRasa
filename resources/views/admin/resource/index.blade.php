@extends('layouts.admin')
@section('title', 'Kelola '.$c['label'])
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="font-display text-3xl font-bold text-forest">Kelola {{ $c['label'] }}</h1>
    <a href="{{ route('admin.resource.create', $c['key']) }}" class="rounded bg-forest px-5 py-2.5 font-semibold text-cream hover:bg-forest-dark">Tambah {{ $c['label'] }}</a>
</div>

<form method="GET" class="mt-5 flex gap-2" role="search">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari…" class="w-full max-w-xs rounded border border-coffee/30 bg-white px-3 py-2" aria-label="Cari">
    <button class="rounded bg-gold px-4 py-2 font-semibold text-coffee-dark">Cari</button>
</form>

@php $hasImage = collect($c['fields'])->contains('type', 'image'); @endphp
<div class="mt-5 overflow-x-auto rounded-lg border border-coffee/15 bg-white">
    <table class="w-full text-left text-sm">
        <thead class="bg-cream-deep">
            <tr>
                @if ($hasImage)<th class="px-4 py-3">Foto</th>@endif
                @foreach ($c['columns'] as $label)<th class="px-4 py-3">{{ $label }}</th>@endforeach
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($items as $item)
            <tr class="border-t border-coffee/10">
                @if ($hasImage)
                    <td class="px-4 py-3">
                        @if ($item->image_url)<img src="{{ $item->image_url }}" alt="" class="h-12 w-16 rounded object-cover">
                        @else<span class="text-coffee/50">–</span>@endif
                    </td>
                @endif
                @foreach ($c['columns'] as $path => $label)
                    @php $v = data_get($item, $path); @endphp
                    <td class="px-4 py-3 {{ $loop->first ? 'font-medium' : '' }}">
                        {{ $v instanceof \Carbon\CarbonInterface ? $v->translatedFormat('d M Y') : ($v ?? '–') }}
                    </td>
                @endforeach
                <td class="whitespace-nowrap px-4 py-3 text-right">
                    <a href="{{ route('admin.resource.edit', [$c['key'], $item->id]) }}" class="text-forest underline">Ubah</a>
                    <form method="POST" action="{{ route('admin.resource.destroy', [$c['key'], $item->id]) }}" class="ml-3 inline"
                          onsubmit="return confirm('Hapus data ini? Tindakan tidak bisa dibatalkan.')">
                        @csrf @method('DELETE')
                        <button class="text-red-700 underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="{{ count($c['columns']) + 2 }}" class="px-4 py-8 text-center text-coffee/70">Belum ada data. Klik “Tambah {{ $c['label'] }}” untuk memulai.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $items->links() }}</div>
@endsection
