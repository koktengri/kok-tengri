@extends('layouts.app')
@section('title', 'Yeni gönderi')
@section('fab-yok', '1')

@section('content')
<section class="kart bolum-k"><h1>Yeni gönderi</h1>
<form method="post" action="{{ route('posts.store') }}">@csrf
@include('community._form', ['post' => null])
<div class="dug-sira"><button class="mavi b">Yayımla</button></div></form></section>
@endsection
