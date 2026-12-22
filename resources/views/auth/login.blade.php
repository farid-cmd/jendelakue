@extends('layout')
@section('isi')
<h2>Masuk</h2>
<form method="post" action="/login">
    @csrf
    <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Password <input type="password" name="password" required></label>
    <p><label><input type="checkbox" name="remember"> Ingat saya</label></p>
    <button>Masuk</button>
    <a class="btn" href="{{ route('google.redirect') }}">Masuk dengan Google</a>
</form>
<p>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
@endsection
