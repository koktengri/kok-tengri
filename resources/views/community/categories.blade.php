@extends('layouts.app')
@section('title', 'Keşfet')

@section('content')
<section class="kart"><div class="sayfa-bas"><h1>Keşfet</h1></div>
    <form action="{{ route('home') }}" method="get"><label class="ara-k"><x-simge name="search" /><input type="search" name="q" placeholder="Yazılarda ara" aria-label="Yazılarda ara" required></label></form>
    <div class="sayfa-ic"><div class="cipler">@forelse ($tags as $tag)<a href="{{ route('tags.show', $tag) }}">#{{ $tag->name }}<small>{{ $tag->posts_count }}</small></a>@empty<span class="acik">Gönderilere etiket eklendikçe burada görünür.</span>@endforelse</div></div>
</section>
<section class="kart"><div class="sayfa-bas"><h2>Kategoriler</h2></div><div class="liste">
    @forelse ($categories as $category)
        <div class="kanal-s"><span class="av b40 r{{ $category->id % 6 }}" aria-hidden="true">{{ mb_strtoupper(mb_substr($category->name, 0, 1)) }}</span><div><b><a href="{{ route('categories.show', $category) }}">{{ $category->name }}</a></b><span>{{ $category->posts_count }} gönderi{{ $category->children_count ? ' · '.$category->children_count.' alt kategori' : '' }}</span>@if ($category->description)<p>{{ $category->description }}</p>@endif</div><a class="hap" href="{{ route('categories.show', $category) }}">Göz at</a></div>
    @empty
        <div class="bos"><x-simge name="compass" /><b>Henüz kategori yok</b></div>
    @endforelse
</div></section>
{{ $categories->links() }}
@endsection
