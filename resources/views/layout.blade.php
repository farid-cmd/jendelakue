<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'JendelaKue')</title>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&family=Mr+Dafoe&family=Zilla+Slab:wght@700&family=Young+Serif&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
</head>
@php
    // Info selalu bergaris; Beranda bergaris saat belum login
    $bergaris = request()->is('info') || (auth()->guest() && View::hasSection('lebar'));
@endphp
<body class="flex min-h-screen flex-col {{ $bergaris ? 'garis' : '' }}">
    <header class="{{ $bergaris ? '' : 'bg-kuning' }}">
        <div class="mx-auto flex max-w-4xl flex-wrap items-baseline justify-between gap-3 px-5 py-5">
            <a href="/pesanan" class="invisible font-display text-3xl text-pandan">JendelaKue</a>
            <nav class="flex items-center gap-5 font-semibold">
                <a href="/pesanan" @class(['rounded-full border-2 px-4', 'border-aren' => ! request()->is('info'), 'border-transparent' => request()->is('info')])>@auth Pesanan @else Beranda @endauth</a>
                <a href="/info" @class(['rounded-full border-2 px-4', 'border-aren' => request()->is('info'), 'border-transparent' => ! request()->is('info')])>Info</a>
                @auth
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="border-0 bg-transparent p-0 text-aren underline">Keluar</button>
                    </form>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-4xl flex-1 px-5 py-12">
        @if (session('ok'))
            <p role="status" class="mb-6 border-l-4 border-pandan pl-3">{{ session('ok') }}</p>
        @endif
        @foreach ($errors->all() as $e)
            <p role="alert" class="mb-3 border-l-4 border-red-700 pl-3 text-red-800">{{ $e }}</p>
        @endforeach

        @hasSection('lebar')
            @yield('lebar')
        @else
            @guest
                <div class="grid items-start gap-12 md:grid-cols-[1fr_24rem]">
                    <div>
                        <h1 class="mb-4 font-display text-4xl leading-tight text-pandan md:text-5xl">Pesan kue tanpa bolak-balik bertanya.</h1>
                        <p class="max-w-md text-lg leading-relaxed">Tulis kue yang Anda mau, kapan dibutuhkan, dan catatan khususnya. Semua pesanan tersimpan di satu tempat.</p>
                    </div>
                    <div>@yield('isi')</div>
                </div>
            @else
                <div class="mx-auto max-w-sm">@yield('isi')</div>
            @endguest
        @endif
    </main>
</body>
</html>