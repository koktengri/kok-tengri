<div class="alt">
    @if ($heart ?? true)
        @auth
            <form method="post" action="{{ route('posts.react', $post) }}" data-yenile="post-{{ $post->id }}">@csrf<input type="hidden" name="reaction" value="{{ $post->my_reaction ?: 'like' }}"><button @class(['adug kalp', 'secili' => $post->my_reaction]) aria-pressed="{{ $post->my_reaction ? 'true' : 'false' }}" aria-label="Beğen, {{ $post->reactions_count }} tepki"><i><x-simge name="heart" /></i>{{ $post->reactions_count ?: '' }}</button></form>
        @else
            <a class="adug" href="{{ route('login') }}" aria-label="Beğenmek için giriş yap, {{ $post->reactions_count }} tepki"><i><x-simge name="heart" /></i>{{ $post->reactions_count ?: '' }}</a>
        @endauth
    @endif
    <a class="adug" href="{{ route('posts.show', $post) }}#comments" aria-label="Yorumlar, {{ $post->comments_count }}"><i><x-simge name="message-square" /></i>{{ $post->comments_count ?: '' }}</a>
    @auth
        <form method="post" action="{{ route('posts.bookmark', $post) }}" data-yenile="post-{{ $post->id }}">@csrf<button @class(['adug', 'secili' => $post->is_bookmarked]) aria-pressed="{{ $post->is_bookmarked ? 'true' : 'false' }}" aria-label="Kaydet"><i><x-simge name="bookmark" /></i></button></form>
    @else
        <a class="adug" href="{{ route('login') }}" aria-label="Kaydetmek için giriş yap"><i><x-simge name="bookmark" /></i></a>
    @endauth
    <button type="button" class="adug" data-paylas="{{ route('posts.show', $post) }}" data-baslik="{{ $post->title }}" aria-label="Paylaş"><i><x-simge name="forward" /></i><span aria-live="polite"></span></button>
    <span class="adug sag-g" title="Görüntülenme"><i><x-simge name="eye" /></i>{{ number_format($post->views_count, 0, ',', '.') }}</span>
</div>