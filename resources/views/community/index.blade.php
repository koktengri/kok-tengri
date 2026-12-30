@extends('layouts.app')
@section('content')
@php
    $popular = request('sort') === 'popular';
    $filters = array_filter(['category' => request('category'), 'q' => request('q')]);
@endphp
@if (request()->filled('q') || $activeCategory)
    <div class="kart bas-k"><div class="bk-ic"><h1>{{ request()->filled('q') ? '“'.request('q').'” için sonuçlar' : $activeCategory->name }}</h1><p>{{ $posts->total() }} gönderi{{ request()->filled('q') && $activeCategory ? ' · '.$activeCategory->name : '' }}</p></div><a class="gri" href="{{ route('home') }}"><x-simge name="x" />Temizle</a></div>
@else
    <h1 class="sr">Kök Tengri: topluluktan yazılar</h1>
@endif
<div class="siralama"><details class="acilir"><summary>{{ $popular ? 'En çok görüntülenen' : 'En yeni' }}<x-simge name="chevron-down" /></summary><div class="menu-k">
    <a href="{{ route('home', $filters) }}" @class(['secili-m' => ! $popular])><x-simge name="clock" />En yeni</a>
    <a href="{{ route('home', $filters + ['sort' => 'popular']) }}" @class(['secili-m' => $popular])><x-simge name="flame" />En çok görüntülenen</a>
</div></details></div>
@forelse ($posts as $post)
    @include('partials.post-card')
@empty
    <x-empty title="Burada henüz gönderi yok">Başka bir kelime dene ya da ilk gönderiyi sen paylaş.</x-empty>
@endforelse
{{ $posts->links() }}
@endsection
