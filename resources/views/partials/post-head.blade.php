<div class="yazar">
    <a href="{{ route('members.show', $post->author) }}" tabindex="-1" aria-hidden="true"><x-avatar :user="$post->author" class="b40" /></a>
    <div class="ad">
        <b><a href="{{ route('members.show', $post->author) }}">{{ $post->author->name }}</a></b>
        <span>@if ($post->category)<em><a href="{{ route('categories.show', $post->category) }}">{{ $post->category->name }}</a></em>@endif<time datetime="{{ ($post->published_at ?? $post->created_at)->toIso8601String() }}">{{ ($post->published_at ?? $post->created_at)->locale('tr')->diffForHumans() }}</time></span>
    </div>
    <x-follow :user="$post->author" :following="(bool) $post->author->is_followed" />
    @if ($post->canBeManagedBy(auth()->user()))
        <details class="acilir">
            <summary class="hap" aria-label="Gönderi menüsü">•••</summary>
            <div class="menu-k">
                <a href="{{ route('posts.edit', $post) }}"><x-simge name="pencil" />Düzenle</a>
                <form method="post" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Gönderi, yorumlarıyla birlikte kalıcı olarak silinecek. Emin misin?')">@csrf @method('DELETE')<button class="kirmizi"><x-simge name="trash-2" />Sil</button></form>
            </div>
        </details>
    @endif
</div>