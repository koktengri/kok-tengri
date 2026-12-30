@props(['user', 'following' => false, 'big' => false])
@if (auth()->guest())
    <a href="{{ route('login') }}" @class(['mavi' => $big, 'hap' => ! $big])>@if ($big)<x-simge name="plus" />@endif Takip et</a>
@elseif (! auth()->user()->is($user))
    <form method="post" action="{{ route('members.follow', $user) }}" data-yenile="icerik">@csrf
        <button @class(['mavi' => $big && ! $following, 'gri' => $big && $following, 'hap' => ! $big, 'oldu' => $following])>@if ($big)<x-simge :name="$following ? 'check' : 'plus'" />@endif {{ $following ? 'Takiptesin' : 'Takip et' }}</button>
    </form>
@endif