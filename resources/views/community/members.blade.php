@extends('layouts.app')
@section('title', 'Üye yönetimi')
@section('fab-yok', '1')

@section('content')
<section class="kart"><div class="sayfa-bas"><h1>Üye yönetimi</h1></div><p class="sayfa-alt">Yalnızca yöneticiler bu sayfaya erişebilir.</p><div class="liste">
@foreach ($members as $member)
    <div class="kanal-s yonet"><x-avatar :user="$member" class="b40" /><div><b><a href="{{ route('members.show', $member) }}">{{ $member->name }}</a></b><span>{{ $member->email }}</span></div>
    @if (auth()->user()->is($member))<span class="cip-d">Kendi hesabın</span>@else<form class="rol-f" method="post" action="{{ route('community.admin.members.role', $member) }}">@csrf @method('PATCH')<div class="girdi"><select name="role" aria-label="{{ $member->name }} rolü">@foreach (['member' => 'Üye', 'author' => 'Yazar', 'editor' => 'Editör', 'admin' => 'Yönetici'] as $role => $label)<option value="{{ $role }}" @selected($member->role === $role)>{{ $label }}</option>@endforeach</select><x-simge name="chevron-down" class="ok" /></div><button class="mavi">Kaydet</button></form>@endif</div>
@endforeach
</div></section>
{{ $members->links() }}
@endsection
