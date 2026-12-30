@extends('layouts.app')
@section('title', $post->title)
@section('description', $post->excerpt ?: \Illuminate\Support\Str::limit($post->plainBody(), 155))
@section('fab-yok', '1')

@section('content')
<article class="kart makale" id="post-{{ $post->id }}">
    @include('partials.post-head')
    <h1>{{ $post->title }}</h1>
    @unless ($post->isPublished())<p class="giris"><span class="cip-d">Yayında değil</span></p>@endunless
    @if ($post->excerpt)<p class="giris">{{ $post->excerpt }}</p>@endif
    @if ($post->isHtml())
        <div class="metin">{!! $post->renderedBody() !!}</div>
    @else
        <div class="metin duz">{{ $post->body }}</div>
    @endif
    @if ($post->tags->isNotEmpty())<div class="etiketler">@foreach ($post->tags as $tag)<a href="{{ route('tags.show', $tag) }}">#{{ $tag->name }}</a>@endforeach</div>@endif
    @if ($post->isPublished())
        <div class="tepkiler">@foreach (['like' => ['👍', 'Beğen'], 'love' => ['❤️', 'Sev'], 'insightful' => ['💡', 'Faydalı'], 'celebrate' => ['🎉', 'Kutla']] as $reaction => [$emoji, $label])
            @auth
                <form class="tepki" method="post" action="{{ route('posts.react', $post) }}" data-yenile="post-{{ $post->id }}">@csrf<input type="hidden" name="reaction" value="{{ $reaction }}"><button @class(['secili' => $post->my_reaction === $reaction]) aria-pressed="{{ $post->my_reaction === $reaction ? 'true' : 'false' }}" title="{{ $label }}" aria-label="{{ $label }}, {{ $reactionCounts[$reaction] ?? 0 }}">{{ $emoji }}<span>{{ $reactionCounts[$reaction] ?? 0 }}</span></button></form>
            @else
                <span class="tepki"><a href="{{ route('login') }}" title="{{ $label }}" aria-label="{{ $label }}, {{ $reactionCounts[$reaction] ?? 0 }}, tepki vermek için giriş yap">{{ $emoji }}<span>{{ $reactionCounts[$reaction] ?? 0 }}</span></a></span>
            @endauth
        @endforeach</div>
        @include('partials.post-actions', ['heart' => false])
    @endif
</article>
@if ($post->isPublished())
<section class="kart yorumlar" id="comments">
    <h3>Yorumlar <span class="say-y">{{ $comments->count() }}</span></h3>
    @auth
        <form method="post" action="{{ route('comments.store', $post) }}">@csrf<div class="yorum-alan"><textarea name="body" rows="1" required minlength="2" maxlength="3000" placeholder="Yorum yaz…" aria-label="Yorumun">{{ old('body') }}</textarea><button aria-label="Yorumu gönder"><x-simge name="send" /></button></div></form>
        @unless (auth()->user()->hasRole('admin', 'editor'))<p class="alan ipucu" style="margin-top:8px">Yorumun onaydan sonra yayımlanır.</p>@endunless
    @else
        <a class="yorum-alan" href="{{ route('login') }}">Yorum yazmak için giriş yap</a>
    @endauth
    @forelse ($comments as $comment)
        <article class="yorum"><a href="{{ route('members.show', $comment->author) }}" tabindex="-1" aria-hidden="true"><x-avatar :user="$comment->author" class="b36" /></a><div class="g"><b><a href="{{ route('members.show', $comment->author) }}">{{ $comment->author->name }}</a></b><time datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->locale('tr')->diffForHumans() }}</time></div><p>{{ $comment->body }}</p></article>
    @empty
        <div class="bos"><x-simge name="message-square" /><b>Henüz yorum yok</b><p>İlk yorumu sen yaz.</p></div>
    @endforelse
</section>
@endif
@endsection
