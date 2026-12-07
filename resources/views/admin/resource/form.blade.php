@extends('layouts.admin')
@php $editing = (bool) $item; @endphp
@section('title', ($editing ? 'Ubah ' : 'Tambah ').$c['label'])
@section('content')
<h1 class="font-display text-3xl font-bold text-forest">{{ $editing ? 'Ubah' : 'Tambah' }} {{ $c['label'] }}</h1>

<form method="POST" enctype="multipart/form-data" class="mt-6 max-w-2xl space-y-5"
      action="{{ $editing ? route('admin.resource.update', [$c['key'], $item->id]) : route('admin.resource.store', $c['key']) }}">
    @csrf
    @if ($editing) @method('PUT') @endif

    @foreach ($c['fields'] as $f)
        @php
            $name = $f['name'];
            $val = old($name, $item?->{$name});
            if ($val instanceof \Carbon\CarbonInterface) { $val = $val->format('Y-m-d'); }
            $required = str_contains($f['rules'], 'required');
            $input = 'mt-1 w-full rounded border border-coffee/30 bg-white px-3 py-2';
        @endphp
        <div>
            @if ($f['type'] === 'checkbox')
                <label class="flex items-center gap-2 text-sm font-medium">
                    <input type="checkbox" name="{{ $name }}" value="1" @checked($val)> {{ $f['label'] }}
                </label>
            @else
                <label for="{{ $name }}" class="text-sm font-medium">{{ $f['label'] }}@if($required) <span class="text-red-700">*</span>@endif</label>

                @if ($f['type'] === 'textarea')
                    <textarea id="{{ $name }}" name="{{ $name }}" rows="5" class="{{ $input }}">{{ $val }}</textarea>
                @elseif ($f['type'] === 'select')
                    <select id="{{ $name }}" name="{{ $name }}" class="{{ $input }}">
                        <option value="">Pilih…</option>
                        @foreach ($f['options'] as $k => $label)<option value="{{ $k }}" @selected($val == $k)>{{ $label }}</option>@endforeach
                    </select>
                @elseif ($f['type'] === 'category')
                    <select id="{{ $name }}" name="{{ $name }}" class="{{ $input }}">
                        <option value="">Pilih kategori…</option>
                        @foreach ($categories as $cat)<option value="{{ $cat->id }}" @selected($val == $cat->id)>{{ $cat->name }}</option>@endforeach
                    </select>
                    @if ($categories->isEmpty())
                        <p class="mt-1 text-sm text-coffee/70">Belum ada kategori untuk jenis ini. <a class="underline" href="{{ route('admin.resource.create', 'categories') }}">Buat kategori</a> dulu.</p>
                    @endif
                @elseif ($f['type'] === 'image')
                    @if ($editing && $item->image_url)<img src="{{ $item->image_url }}" alt="Foto saat ini" class="mb-2 mt-1 h-32 rounded object-cover">@endif
                    <input id="{{ $name }}" type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" class="{{ $input }}">
                    <p class="mt-1 text-xs text-coffee/70">JPG, PNG, atau WebP, maksimal 2 MB.@if($editing) Kosongkan jika tidak ingin mengganti foto.@endif</p>
                @elseif ($f['type'] === 'date')
                    <input id="{{ $name }}" type="date" name="{{ $name }}" value="{{ $val }}" class="{{ $input }}">
                @else
                    <input id="{{ $name }}" type="text" name="{{ $name }}" value="{{ $val }}" class="{{ $input }}">
                @endif
            @endif
            @error($name)<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
    @endforeach

    <div class="flex gap-3">
        <button class="rounded bg-forest px-6 py-2.5 font-semibold text-cream hover:bg-forest-dark">Simpan {{ $c['label'] }}</button>
        <a href="{{ route('admin.resource.index', $c['key']) }}" class="rounded border border-coffee/40 px-6 py-2.5">Batal</a>
    </div>
</form>
@endsection
