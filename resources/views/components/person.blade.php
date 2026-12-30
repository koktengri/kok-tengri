@props(['user'])
<div class="kanal-s">
    <a href="{{ route('members.show', $user) }}" tabindex="-1" aria-hidden="true"><x-avatar :user="$user" class="b40" /></a>
    <div><b><a href="{{ route('members.show', $user) }}">{{ $user->name }}</a></b><span>{{ $slot }}</span></div>
    <x-follow :user="$user" :following="(bool) $user->is_followed" />
</div>