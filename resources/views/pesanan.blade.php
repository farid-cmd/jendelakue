@extends('layout')
@section('lebar')
@auth
<section class="border-b-2 border-aren pb-8">
    <h2>Buat pesanan</h2>
    <form method="post" action="/pesanan" class="grid items-end gap-x-4 sm:grid-cols-2">
        @csrf
        <label>Acara <input name="judul" value="{{ old('judul') }}" placeholder="Rapat kantor" required></label>
        <label>Tanggal antar <input type="date" name="tanggal" min="{{ today()->toDateString() }}" value="{{ old('tanggal') }}" required></label>
        <label>Pesanan <input name="uraian" value="{{ old('uraian') }}" placeholder="Snack kotak" required></label>
        <label>Jumlah <input type="number" name="qty" min="1" value="{{ old('qty') }}" required></label>
        <div class="sm:col-span-2"><button class="w-full sm:w-auto">Kirim pesanan</button></div>
    </form>
</section>

<section class="pt-10">
    <h2>Pesanan saya</h2>
    @forelse ($pesanan as $p)
        @php
            $awal = $p->items->first()?->tanggal;
        @endphp
        <article class="grid gap-x-6 gap-y-2 border-t border-aren/20 py-6 sm:grid-cols-[7rem_1fr_auto]">
            <div class="font-display text-pandan">
                @if ($awal)
                    @php $tgl = \Illuminate\Support\Carbon::parse($awal); @endphp
                    <span class="text-4xl">{{ $tgl->format('d') }}</span>
                    <span class="block">{{ $tgl->translatedFormat('F Y') }}</span>
                @endif
            </div>
            <div>
                <h3 class="text-lg font-bold">{{ $p->judul }}</h3>
                @foreach ($p->items as $i)
                    <p>{{ $i->qty }} × {{ $i->uraian }}
                        @if ($i->tanggal != $awal)
                            <span class="text-sm text-aren/60">(diantar {{ \Illuminate\Support\Carbon::parse($i->tanggal)->translatedFormat('d F Y') }})</span>
                        @endif
                    </p>
                @endforeach
            </div>
            <div class="sm:text-right">
                <span @class([
                    'inline-block border-b-4 font-semibold',
                    'border-kuning' => $p->status === 'baru',
                    'border-pandan/40' => $p->status === 'diproses',
                    'border-pandan' => $p->status === 'selesai',
                ])>{{ ucfirst($p->status) }}</span>
                <p class="mt-2">
                    {{ $p->status === 'baru' ? 'Menunggu konfirmasi harga' : 'Total: Rp ' . number_format($p->rekap()['Tagihan'], 0, ',', '.') }}
                </p>
            </div>
        </article>
    @empty
        <p class="border-t border-aren/20 py-8">Belum ada pesanan. Isi formulir untuk membuat yang pertama.</p>
    @endforelse
</section>
@else
<section class="garis -my-12 mx-[calc(50%-50vw)] flex min-h-[calc(100vh-5rem)] flex-col justify-between gap-10 px-6 py-8 sm:px-12">
    <div class="my-auto text-center">
        <h1 class="-rotate-6 font-script text-[clamp(4rem,17vw,12rem)] leading-none">Jendela Kue</h1>
        <p class="mt-6 font-slab text-2xl font-bold sm:text-3xl">Kue &amp; Nasi Kotak<br>untuk Acara Anda</p>
    </div>
    <div class="grid items-end gap-5 text-center sm:grid-cols-3">
        <p class="font-bold sm:text-left">Pesan dari rumah.<br>Pantau statusnya di sini.</p>
        <a class="justify-self-center rounded-full bg-aren px-7 py-3 font-bold text-mint hover:brightness-125 focus-visible:outline-3 focus-visible:outline-aren" href="{{ route('register') }}">Daftar sekarang</a>
        <a class="font-bold underline sm:justify-self-end" href="{{ route('login') }}">Masuk</a>
    </div>
</section>
@endauth
@endsection
