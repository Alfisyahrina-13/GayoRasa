@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<h1 class="font-display text-3xl font-bold text-forest">Dashboard</h1>
<p class="mt-1 text-coffee/80">Ringkasan data yang tampil di situs.</p>

<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($stats as $key => $s)
        <a href="{{ route('admin.resource.index', $key) }}" class="rounded-lg border border-coffee/15 bg-white p-5 hover:border-gold">
            <p class="text-sm text-coffee/70">{{ $s['label'] }}</p>
            <p class="mt-1 font-display text-4xl font-bold text-forest">{{ $s['count'] }}</p>
        </a>
    @endforeach
</div>

<h2 class="mt-10 font-display text-xl font-bold text-forest">Data terbaru</h2>
<div class="mt-3 overflow-x-auto rounded-lg border border-coffee/15 bg-white">
    <table class="w-full text-left text-sm">
        <thead class="bg-cream-deep"><tr><th class="px-4 py-3">Jenis</th><th class="px-4 py-3">Judul</th><th class="px-4 py-3">Ditambahkan</th><th class="px-4 py-3"></th></tr></thead>
        <tbody>
        @forelse ($recent as $r)
            <tr class="border-t border-coffee/10">
                <td class="px-4 py-3">{{ $r['type'] }}</td>
                <td class="px-4 py-3 font-medium">{{ $r['title'] }}</td>
                <td class="px-4 py-3">{{ $r['at']->diffForHumans() }}</td>
                <td class="px-4 py-3 text-right"><a class="text-forest underline" href="{{ $r['url'] }}">Ubah</a></td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-4 py-6 text-center text-coffee/70">Belum ada data. Mulai dari menu di samping.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
