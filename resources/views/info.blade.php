@extends('layout')
@section('judul', 'Info | JendelaKue')
@section('lebar')
<section @class(['-my-12 mx-[calc(50%-50vw)] flex min-h-[calc(100vh-5rem)] flex-col gap-16 px-6 py-8 sm:px-12', 'garis' => auth()->check()])>
    <div class="text-center">
        <h1 class="-rotate-6 font-script text-[clamp(4rem,14vw,9rem)] leading-none">Info</h1>
        <p class="mt-4 font-slab text-2xl font-bold sm:text-3xl">Sebelum Anda<br>Memesan</p>
    </div>

    <div class="mx-auto grid w-full max-w-4xl gap-10 text-center sm:grid-cols-3">
        @foreach ([
            'Masuk ke akun' => 'Daftar dulu jika belum punya akun.',
            'Isi pesanan' => 'Pilih kue, jumlah, dan tanggal yang dibutuhkan.',
            'Tunggu konfirmasi' => 'Toko memeriksa pesanan sebelum mulai membuatnya.',
        ] as $judul => $keterangan)
            <div>
                <h2 class="font-slab font-bold">{{ $loop->iteration }}. {{ $judul }}</h2>
                <p class="font-bold">{{ $keterangan }}</p>
            </div>
        @endforeach
    </div>

    <div class="mx-auto grid w-full max-w-4xl gap-10 text-center sm:grid-cols-3">
        @foreach ([
            'Baru' => 'Pesanan terkirim dan menunggu konfirmasi harga.',
            'Diproses' => 'Pesanan sedang dikerjakan.',
            'Selesai' => 'Pesanan sudah selesai.',
        ] as $status => $arti)
            <div>
                <h2 class="font-slab font-bold">{{ $status }}</h2>
                <p class="font-bold">{{ $arti }}</p>
            </div>
        @endforeach
    </div>

    <div class="mx-auto w-full max-w-xl">
        <h2 class="text-center font-slab font-bold">Tanya jawab</h2>
        @foreach ([
            'Berapa hari sebelumnya harus memesan?' => 'Tergantung jenis dan jumlah kue. Untuk acara besar, pesan lebih awal.',
            'Bisakah menambahkan tulisan di kue?' => 'Cantumkan tulisannya di catatan pesanan, lengkap dengan ejaan yang benar.',
            'Bagaimana jika ingin mengubah pesanan?' => 'Hubungi toko secepatnya, sebelum kue mulai dibuat.',
        ] as $tanya => $jawab)
            <details class="border-b-2 border-aren py-3 font-bold">
                <summary class="cursor-pointer">{{ $tanya }}</summary>
                <p class="mt-2">{{ $jawab }}</p>
            </details>
        @endforeach
    </div>

    <div class="grid gap-5 text-center font-bold sm:grid-cols-3">
        <p class="sm:text-left">Jam buka<br>[Isi hari dan jam buka]</p>
        <p>WhatsApp<br>[Isi nomor WhatsApp]</p>
        <p class="sm:text-right">Alamat<br>[Isi alamat toko]</p>
    </div>
</section>
@endsection