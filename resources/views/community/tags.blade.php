@extends('layouts.app')
@section('title', 'Etiketler')

@section('content')
<section class="kart"><div class="sayfa-bas"><h1>Etiketler</h1></div><p class="sayfa-alt">En çok kullanılanlar önce gösterilir.</p>
<div class="sayfa-ic"><div class="cipler">@forelse ($tags as $tag)<a href="{{ route('tags.show', $tag) }}">#{{ $tag->name }}<small>{{ $tag->posts_count }}</small></a>@empty<span class="acik">Gönderilere etiket eklendikçe burada listelenir.</span>@endforelse</div></div></section>
{{ $tags->links() }}
@endsection
