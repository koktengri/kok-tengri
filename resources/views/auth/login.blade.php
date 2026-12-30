@extends('layouts.app')
@section('title', 'Giriş yap')
@section('tek', '1')
@section('fab-yok', '1')

@section('content')
<section class="kart giris-k"><h1>Giriş yap</h1><p class="alt-y">Topluluğa katılmak ve hesabına erişmek için giriş yap.</p>
<x-status />
<form method="post" action="{{ route('login') }}">@csrf
<label class="girdi"><x-simge name="mail" /><input type="email" name="email" placeholder="E-posta" aria-label="E-posta" autocomplete="email" required value="{{ old('email') }}"></label>
<label class="girdi"><x-simge name="lock" /><input type="password" name="password" placeholder="Şifre" aria-label="Şifre" autocomplete="current-password" required></label>
<div class="sat"><label class="onay"><input type="checkbox" name="remember" value="1"><span class="kutucuk"><x-simge name="check" /></span>Beni hatırla</label><a class="bag" href="{{ route('password.request') }}">Şifremi unuttum</a></div>
<button class="mavi tam b">Giriş yap</button></form>
<p class="dip">Henüz hesabın yok mu? <a href="{{ route('register') }}">Ücretsiz kayıt ol</a></p></section>
@endsection
