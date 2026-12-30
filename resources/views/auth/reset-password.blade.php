@extends('layouts.app')
@section('title', 'Yeni şifre')
@section('tek', '1')
@section('fab-yok', '1')

@section('content')
<section class="kart giris-k"><h1>Yeni şifreni belirle</h1><p class="alt-y">En az 10 karakterlik bir şifre seç.</p>
<x-status />
<form method="post" action="{{ route('password.update') }}">@csrf
<input type="hidden" name="token" value="{{ $token }}">
<label class="girdi"><x-simge name="mail" /><input type="email" name="email" placeholder="E-posta" aria-label="E-posta" autocomplete="email" required value="{{ old('email', $email) }}"></label>
<label class="girdi"><x-simge name="lock" /><input type="password" name="password" placeholder="Şifre (en az 10 karakter)" aria-label="Şifre (en az 10 karakter)" autocomplete="new-password" required minlength="10"></label>
<label class="girdi"><x-simge name="lock" /><input type="password" name="password_confirmation" placeholder="Şifreyi tekrar gir" aria-label="Şifreyi tekrar gir" autocomplete="new-password" required minlength="10"></label>
<button class="mavi tam b">Şifreyi değiştir</button></form>
<p class="dip"><a href="{{ route('login') }}">Girişe dön</a></p></section>
@endsection
