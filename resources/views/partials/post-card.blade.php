<article class="kart yazi" id="post-{{ $post->id }}">
    @include('partials.post-head')
    <h2><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
    <p class="ozet">{{ $post->excerpt ?: \Illuminate\Support\Str::limit($post->plainBody(), 260) }}</p>
    @if ($post->tags->isNotEmpty())<div class="etiketler">@foreach ($post->tags as $tag)<a href="{{ route('tags.show', $tag) }}">#{{ $tag->name }}</a>@endforeach</div>@endif
    @include('partials.post-actions')
</article>