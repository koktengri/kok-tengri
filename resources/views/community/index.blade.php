@extends('layouts.app')
@section('sag')
<section class="kutu"><h3>Kök Tengri topluluğu</h3><p class="acik">Fikirler burada kök salar. Oku, yaz, tartış.</p>
    <div class="istatistik"><div><b>{{ number_format($memberCount, 0, ',', '.') }}</b><span>Üye</span></div><div><b>{{ number_format($publishedCount, 0, ',', '.') }}</b><span>Gönderi</span></div></div>
    @guest<a class="mavi tam" href="{{ route('register') }}">Ücretsiz katıl</a>@else<a class="mavi tam" href="{{ route('posts.create') }}"><x-simge name="pencil" />Yazı yaz</a>@endguest
</section>
@endsection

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
