@extends('layouts.app')
@section('title', 'Üyeler')

@section('content')
<section class="kart"><div class="sayfa-bas"><h1>Üyeler</h1></div>
<form method="get"><label class="ara-k"><x-simge name="search" /><input type="search" name="q" value="{{ request('q') }}" placeholder="Üye ara" aria-label="Üye ara"></label></form>
<div class="liste">@forelse ($members as $member)<x-person :user="$member">{{ $member->roleLabel() }} · {{ $member->posts_count }} gönderi · {{ $member->followers_count }} takipçi</x-person>@empty<div class="bos"><x-simge name="users-round" /><b>Üye bulunamadı</b><p>Başka bir ad dene.</p></div>@endforelse</div></section>
{{ $members->links() }}
@endsection
