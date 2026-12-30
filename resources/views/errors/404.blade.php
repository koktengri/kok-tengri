@extends('layouts.app')
@section('title', 'Sayfa bulunamadı')
@section('tek', '1')
@section('fab-yok', '1')

@section('content')
<section class="kart hata-k"><div class="kod-n">404</div><h1>Sayfa bulunamadı</h1><p>Aradığın sayfa taşınmış, silinmiş ya da hiç var olmamış olabilir.</p><div class="dug-sira"><a class="mavi b" href="{{ route('home') }}">Ana sayfaya dön</a></div></section>
@endsection
