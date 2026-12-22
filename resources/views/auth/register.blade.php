@extends('layout')
@section('isi')
<h2>Daftar</h2>
<form method="post" action="/register">
    @csrf
    <label>Nama <input name="name" value="{{ old('name') }}" required></label>
    <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Password (minimal 8 karakter) <input type="password" name="password" required></label>
    <label>Ulangi password <input type="password" name="password_confirmation" required></label>
    <button>Daftar</button>
    <a class="btn" href="{{ route('google.redirect') }}">Daftar dengan Google</a>
</form>
<p>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection