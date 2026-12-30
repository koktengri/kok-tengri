@extends('layouts.app')
@section('title', '#'.$tag->name)

@section('content')
<div class="kart bas-k"><span class="ikon-k"><x-simge name="hash" /></span><div class="bk-ic"><h1>{{ $tag->name }}</h1><p>{{ $posts->total() }} gönderi</p></div></div>
@forelse ($posts as $post)
    @include('partials.post-card')
@empty
    <x-empty title="Burada henüz gönderi yok">Bu etiketle henüz yayımlanmış gönderi yok.</x-empty>
@endforelse
{{ $posts->links() }}
@endsection
