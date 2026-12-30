@extends('layouts.app')
@section('title', 'Şifremi unuttum')
@section('tek', '1')
@section('fab-yok', '1')

@section('content')
<section class="kart giris-k"><h1>Şifreni sıfırla</h1><p class="alt-y">E-posta adresini yaz, sana bir sıfırlama bağlantısı gönderelim.</p>
<x-status />
<form method="post" action="{{ route('password.email') }}">@csrf
<label class="girdi"><x-simge name="mail" /><input type="email" name="email" placeholder="E-posta" aria-label="E-posta" autocomplete="email" required value="{{ old('email') }}"></label>
<button class="mavi tam b">Bağlantı gönder</button></form>
<p class="dip"><a href="{{ route('login') }}">Girişe dön</a></p></section>
@endsection
