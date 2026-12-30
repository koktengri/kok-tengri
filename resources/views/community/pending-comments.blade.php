@extends('layouts.app')
@section('title', 'Yorum moderasyonu')
@section('fab-yok', '1')

@section('content')
<div class="kart bas-k"><span class="ikon-k"><x-simge name="shield" /></span><div class="bk-ic"><h1>Yorum moderasyonu</h1><p>{{ $comments->total() }} yorum bekliyor</p></div></div>
@forelse ($comments as $comment)
    <article class="kart yorumlar"><div class="yorum" style="padding:0"><x-avatar :user="$comment->author" class="b36" /><div class="g"><b>{{ $comment->author->name }}</b><time datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->locale('tr')->diffForHumans() }} · <a href="{{ route('posts.show', $comment->post) }}" style="color:var(--accent)">{{ $comment->post->title }}</a></time></div><p>{{ $comment->body }}</p>
    <div class="dug-sira">@foreach (['visible' => ['Onayla', 'mavi', 'check'], 'rejected' => ['Reddet', 'gri', 'x']] as $status => [$label, $style, $icon])<form method="post" action="{{ route('community.admin.comments.moderate', $comment) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $status }}"><button class="{{ $style }}"><x-simge :name="$icon" />{{ $label }}</button></form>@endforeach</div></div></article>
@empty
    <x-empty icon="shield" title="Bekleyen yorum yok">Yeni yorumlar onay için burada görünür.</x-empty>
@endforelse
{{ $comments->links() }}
@endsection
