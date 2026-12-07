<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>Masuk Admin – GayoRasa</title>
    <meta name="robots" content="noindex">
</head>
<body class="kerawang-bg kerawang-drift flex min-h-screen items-center justify-center bg-forest-dark px-4">
    <div class="w-full max-w-md rounded-lg bg-cream p-8 shadow-xl">
        <p class="font-display text-3xl font-bold text-forest">GayoRasa</p>
        <h1 class="mt-1 text-lg font-semibold">Masuk ke panel admin</h1>

        @if (session('success'))
            <p role="status" class="mt-4 rounded bg-forest/10 px-3 py-2 text-sm text-forest">{{ session('success') }}</p>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="text-sm font-medium">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="mt-1 w-full rounded border border-coffee/30 bg-white px-3 py-2">
                @error('email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="text-sm font-medium">Kata sandi</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="mt-1 w-full rounded border border-coffee/30 bg-white px-3 py-2">
                @error('password')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <button class="w-full rounded bg-forest px-4 py-3 font-semibold text-cream hover:bg-forest-dark">Masuk</button>
        </form>
        <a href="{{ route('home') }}" class="mt-5 inline-block text-sm text-coffee underline">Kembali ke beranda</a>
    </div>
</body>
</html>
