@extends('layouts.app')
@section('title', 'Kayıt ol')
@section('tek', '1')
@section('fab-yok', '1')

@section('content')
<section class="kart giris-k"><h1>Topluluğa katıl</h1><p class="alt-y">Hesabını oluştur, yazı paylaş ve sohbete katıl.</p>
<x-status />
<form method="post" action="{{ route('register') }}">@csrf
<label class="girdi"><x-simge name="user-round" /><input type="text" name="name" placeholder="Adın" aria-label="Adın" autocomplete="name" required maxlength="80" value="{{ old('name') }}"></label>
<label class="girdi"><x-simge name="mail" /><input type="email" name="email" placeholder="E-posta" aria-label="E-posta" autocomplete="email" required value="{{ old('email') }}"></label>
<label class="girdi"><x-simge name="lock" /><input type="password" name="password" placeholder="Şifre (en az 10 karakter)" aria-label="Şifre (en az 10 karakter)" autocomplete="new-password" required minlength="10"></label>
<label class="girdi"><x-simge name="lock" /><input type="password" name="password_confirmation" placeholder="Şifreyi tekrar gir" aria-label="Şifreyi tekrar gir" autocomplete="new-password" required minlength="10"></label>
<button class="mavi tam b">Hesap oluştur</button></form>
<p class="dip">Zaten üye misin? <a href="{{ route('login') }}">Giriş yap</a></p></section>
@endsection
