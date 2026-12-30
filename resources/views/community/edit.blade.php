@extends('layouts.app')
@section('title', 'Gönderiyi düzenle')
@section('fab-yok', '1')

@section('content')
<section class="kart bolum-k"><h1>Gönderiyi düzenle</h1>
<form method="post" action="{{ route('posts.update', $post) }}">@csrf @method('PUT')
@include('community._form')
<div class="dug-sira"><a class="gri b" href="{{ route('posts.show', $post) }}">Vazgeç</a><button class="mavi b">Değişiklikleri kaydet</button></div></form></section>
@endsection
