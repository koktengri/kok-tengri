@extends('layouts.app')
@section('title', $user->name)

@section('content')
<section class="kart profil"><div class="kapak"></div><div class="ust3">
    <x-avatar :user="$user" class="buyuk" />
    <div class="dug">@if (auth()->user()?->is($user))<a class="gri" href="{{ route('posts.create') }}"><x-simge name="pencil" />Yazı yaz</a>@else<x-follow :user="$user" :following="$isFollowing" big />@endif</div>
    <h1>{{ $user->name }}</h1>
    <div class="tut"><span>{{ $user->roleLabel() }}</span><span><x-simge name="calendar" />{{ $user->created_at->locale('tr')->translatedFormat('F Y') }}</span></div>
    <div class="sayi"><a href="{{ route('members.show', [$user, 'tab' => 'followers']) }}"><b>{{ $user->followers_count }}</b> takipçi</a><a href="{{ route('members.show', [$user, 'tab' => 'following']) }}"><b>{{ $user->following_count }}</b> takip</a><span><b>{{ $user->posts_count }}</b> yazı</span></div>
</div></section>
<nav class="kart psekme-k" aria-label="Profil bölümleri"><div class="psekme">@foreach (['posts' => 'Yazılar', 'followers' => 'Takipçiler', 'following' => 'Takip ettikleri'] as $key => $label)<a href="{{ route('members.show', $key === 'posts' ? $user : [$user, 'tab' => $key]) }}" @class(['aktif' => $tab === $key]) @if ($tab === $key) aria-current="page" @endif>{{ $label }}</a>@endforeach</div></nav>
@if ($tab === 'posts')
    @forelse ($items as $post)
        @include('partials.post-card')
    @empty
        <x-empty title="Henüz yazı yok">{{ $user->name }} henüz bir şey paylaşmadı.</x-empty>
    @endforelse
@elseif ($items->isEmpty())
    <x-empty icon="users-round" title="Liste boş">{{ $tab === 'followers' ? 'Henüz takipçisi yok.' : 'Henüz kimseyi takip etmiyor.' }}</x-empty>
@else
    <section class="kart liste">@foreach ($items as $member)<x-person :user="$member">{{ $member->roleLabel() }}</x-person>@endforeach</section>
@endif
{{ $items->links() }}
@endsection
