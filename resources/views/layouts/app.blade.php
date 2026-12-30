<!doctype html>
@php
    $me = auth()->user();
    $single = $__env->hasSection('tek');
@endphp
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@hasSection('title')@yield('title') · Kök Tengri @else Kök Tengri — Fikirlerin buluştuğu yer @endif</title>
    <meta name="description" content="@yield('description', 'Kök Tengri: kültür, tarih ve fikirler üzerine bağımsız topluluk. Oku, paylaş, tartış.')">
    <meta name="theme-color" content="#F7F7F7">
    <script>
        (function () {
            var theme = null;
            try { theme = localStorage.getItem('tema'); } catch (error) {}
            theme = theme || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.dataset.theme = theme;
            document.querySelector('meta[name=theme-color]').content = theme === 'dark' ? '#26282B' : '#F7F7F7';
        })();
    </script>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="32x32">
    <link rel="icon" href="{{ asset('logo.svg') }}?v=2" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <link rel="preload" href="{{ asset('fonts/Roboto.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/koktengri.css') }}?v={{ filemtime(public_path('css/koktengri.css')) }}">
    <script src="{{ asset('js/koktengri.js') }}?v={{ filemtime(public_path('js/koktengri.js')) }}" defer></script>
</head>
<body>
<a class="atla" href="#icerik">İçeriğe atla</a>
<header class="ust"><div class="ust-ic">
    <div class="logolar"><a class="logo" href="{{ route('home') }}" aria-label="Kök Tengri ana sayfa">@include('partials.logo')kök tengri</a><a class="logo ografi-l" href="https://ografi.com" target="_blank" rel="noopener" aria-label="Ografi (yeni sekmede açılır)">@include('partials.ografi-logo')Ografi</a></div>
    <div class="ust-orta">@unless (request()->routeIs('home'))<a class="r6-header-back geri-d" href="{{ route('home') }}" data-geri aria-label="Geri"><x-simge name="chevron-left" /></a>@endunless</div>
    <div class="sagu">
        <button type="button" class="idug" data-ara aria-label="Ara"><x-simge name="search" /></button>
        <button type="button" class="idug" data-tema aria-label="Koyu temayı aç ya da kapat"><x-simge name="moon" class="gunduz" /><x-simge name="sun" class="gece" /></button>
        @if ($me)
            <a class="yaz" href="{{ route('posts.create') }}"><x-simge name="plus" />Yaz</a>
            <details class="ben-k">
                <summary aria-label="Hesap menüsü"><x-avatar :user="$me" class="b36" /></summary>
                <div class="menu-k">
                    <a class="kim" href="{{ route('members.show', $me) }}"><x-avatar :user="$me" class="b40" /><div><b>{{ $me->name }}</b><span>{{ $me->roleLabel() }}</span></div></a>
                    <a href="{{ route('bookmarks.index') }}"><x-simge name="bookmark" />Kaydedilenler</a>
                    @if ($me->hasRole('admin', 'editor'))
                        <a href="{{ route('community.admin.comments.pending') }}"><x-simge name="shield" />Yorum moderasyonu</a>
                        <a href="{{ url('/cp') }}"><x-simge name="settings" />Yönetim paneli</a>
                    @endif
                    @if ($me->hasRole('admin'))<a href="{{ route('community.admin.members') }}"><x-simge name="users-round" />Üye yönetimi</a>@endif
                    <hr>
                    <form method="post" action="{{ route('logout') }}">@csrf<button><x-simge name="log-out" />Çıkış yap</button></form>
                </div>
            </details>
        @else
            <a class="giris-d m" href="{{ route('login') }}"><x-simge name="log-in" />Giriş yap</a>
        @endif
    </div>
    @unless (request()->routeIs('home'))<a class="r6-header-back geri-m mob" href="{{ route('home') }}" data-geri aria-label="Geri"><x-simge name="chevron-left" /></a>@endunless
    <button type="button" class="idug mob-ust" data-tema aria-label="Koyu temayı aç ya da kapat"><x-simge name="moon" class="gunduz" /><x-simge name="sun" class="gece" /></button>
</div></header>

<div @class(['duzen', 'tek' => $single])>
    @unless ($single)
    <aside class="sol" aria-label="Gezinme">
        <nav class="nav" aria-label="Akış">
            <a href="{{ route('home', ['sort' => 'popular']) }}" @class(['aktif' => request()->routeIs('home') && request('sort') === 'popular'])><x-simge name="flame" />Popüler</a>
            <a href="{{ route('home') }}" @class(['aktif' => request()->routeIs('home') && request('sort') !== 'popular' && ! request('category')])><x-simge name="clock" />Yeni</a>
            <a href="{{ route('categories.index') }}" @class(['aktif' => request()->routeIs('categories.index')])><x-simge name="compass" />Keşfet</a>
            <a href="{{ route('tags.index') }}" @class(['aktif' => request()->routeIs('tags.*')])><x-simge name="hash" />Etiketler</a>
            <a href="{{ route('members.index') }}" @class(['aktif' => request()->routeIs('members.index')])><x-simge name="users-round" />Üyeler</a>
            @auth<a href="{{ route('bookmarks.index') }}" @class(['aktif' => request()->routeIs('bookmarks.index')])><x-simge name="bookmark" />Kaydedilenler</a>@endauth
        </nav>
        @if ($menuCategories->isNotEmpty())
            <div class="nav-bas">Kategoriler</div>
            <nav class="nav" aria-label="Kategoriler">@foreach ($menuCategories as $item)
                <a href="{{ route('categories.show', $item) }}" @class(['kanal', 'aktif' => request()->route('category')?->id === $item->id])><span class="av b28 r{{ $item->id % 6 }}" aria-hidden="true">{{ mb_strtoupper(mb_substr($item->name, 0, 1)) }}</span>{{ $item->name }}</a>
            @endforeach</nav>
        @endif
        <div class="sol-alt"><a href="{{ route('pages.about') }}">Hakkında</a><a href="{{ route('pages.rules') }}">Kurallar</a><a href="{{ route('pages.privacy') }}">Gizlilik</a><br>Kök Tengri © {{ date('Y') }}</div>
    </aside>
    @endunless

    <main class="akis" id="icerik">
        @unless ($single)<x-status />@endunless
        @yield('content')
    </main>

    @unless ($single)
    <aside class="sag" aria-label="Sağ sütun">
        @yield('sag')
        @if ($popularPosts->isNotEmpty())
            <section class="kutu"><h3>Popüler yazılar<a href="{{ route('home', ['sort' => 'popular']) }}">Tümü</a></h3>
                @foreach ($popularPosts as $item)<a class="pop" href="{{ route('posts.show', $item) }}"><div><b>{{ $item->title }}</b><span><x-simge name="eye" />{{ number_format($item->views_count, 0, ',', '.') }}</span></div></a>@endforeach
            </section>
        @endif
        @if ($popularTags->isNotEmpty())
            <section class="kutu"><h3>Etiketler<a href="{{ route('tags.index') }}">Tümü</a></h3><div class="cipler">@foreach ($popularTags as $item)<a href="{{ route('tags.show', $item) }}">#{{ $item->name }}<small>{{ $item->posts_count }}</small></a>@endforeach</div></section>
        @endif
        <section class="kutu tanitim-k" aria-label="Reklam">
            <small>Reklam</small>
            <a href="https://ografi.com" target="_blank" rel="sponsored noopener">
                <span class="logo">@include('partials.ografi-logo')Ografi</span>
                <b>Bilgi, fikir ve topluluk platformu</b>
                <p>Bilimden tarihe, teknolojiden geziye yeni yazılar keşfet.</p>
                <span class="mavi tam">Ografi’yi ziyaret et</span>
            </a>
        </section>
    </aside>
    @endunless
</div>

@if ($me && ! $__env->hasSection('fab-yok'))<a class="fab mavi" href="{{ route('posts.create') }}" aria-label="Yeni yazı"><x-simge name="pencil" /></a>@endif
<nav class="alt-menu" aria-label="Ana gezinme">
    <a href="{{ route('home') }}" @class(['aktif' => request()->routeIs('home')]) aria-label="Ana sayfa"><x-simge name="house" /></a>
    <a href="{{ route('categories.index') }}" @class(['aktif' => request()->routeIs('categories.*', 'tags.*')]) aria-label="Keşfet"><x-simge name="search" /></a>
    <a href="{{ route('members.index') }}" @class(['aktif' => request()->routeIs('members.index')]) aria-label="Üyeler"><x-simge name="users-round" /></a>
    <a href="{{ route('bookmarks.index') }}" @class(['aktif' => request()->routeIs('bookmarks.index')]) aria-label="Kaydedilenler"><x-simge name="bookmark" /></a>
    @if ($me)<a href="{{ route('members.show', $me) }}" aria-label="Profilim"><x-avatar :user="$me" /></a>@else<a href="{{ route('login') }}" @class(['aktif' => request()->routeIs('login', 'register')]) aria-label="Giriş yap"><x-simge name="user-round" /></a>@endif
</nav>

<dialog class="ara-p" aria-label="Arama"><form action="{{ route('home') }}" method="get"><label class="ara-k"><x-simge name="search" /><input type="search" name="q" value="{{ is_string(request('q')) && request()->routeIs('home') ? request('q') : '' }}" placeholder="Yazılarda ara" aria-label="Yazılarda ara" required></label></form></dialog>
</body>
</html>