@extends('layouts.app')
@section('title', $category->name)

@section('content')
<div class="kart bas-k"><span class="av b40 r{{ $category->id % 6 }}" aria-hidden="true">{{ mb_strtoupper(mb_substr($category->name, 0, 1)) }}</span><div class="bk-ic"><h1>{{ $category->name }}</h1><p>{{ $category->description ?: $posts->total().' gönderi' }}</p></div></div>
@forelse ($posts as $post)
    @include('partials.post-card')
@empty
    <x-empty title="Burada henüz gönderi yok">Bu kategorideki ilk gönderiyi sen paylaş.</x-empty>
@endforelse
{{ $posts->links() }}
@endsection
