@extends('layouts.app')
@section('title', 'Kaydedilenler')

@section('content')
<div class="kart bas-k"><span class="ikon-k"><x-simge name="bookmark" /></span><div class="bk-ic"><h1>Kaydedilenler</h1><p>{{ $bookmarks->total() }} gönderi</p></div></div>
@forelse ($bookmarks as $bookmark)
    @include('partials.post-card', ['post' => $bookmark->post])
@empty
    <x-empty icon="bookmark" title="Henüz gönderi kaydetmedin">Bir gönderinin altındaki kaydet simgesine dokun.</x-empty>
@endforelse
{{ $bookmarks->links() }}
@endsection
