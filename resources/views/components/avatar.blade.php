@props(['user'])
<span {{ $attributes->class(['av', 'r'.($user->id % 6)]) }} aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>