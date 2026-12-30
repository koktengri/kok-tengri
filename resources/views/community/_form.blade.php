<div class="alan"><label class="et" for="title">Başlık</label><div class="girdi"><input id="title" name="title" required maxlength="180" value="{{ old('title', $post?->title) }}"></div></div>
<div class="alan"><label class="et" for="excerpt">Kısa açıklama <small>isteğe bağlı</small></label><textarea id="excerpt" name="excerpt" rows="2" maxlength="500" class="girdi" style="min-height:76px">{{ old('excerpt', $post?->excerpt) }}</textarea></div>
@if ($post?->isHtml())
    <p class="alan ipucu">Bu gönderinin içeriği panelde biçimlendirildiği için yalnızca panelden düzenlenebilir.</p>
@else
    <div class="alan"><label class="et" for="body">İçerik</label><textarea id="body" name="body" required minlength="20" maxlength="50000" class="girdi uzun" placeholder="Düşüncelerini paylaş…">{{ old('body', $post?->body) }}</textarea><p class="ipucu">Düz metin olarak yayımlanır, en az 20 karakter.</p></div>
@endif
<div class="iki">
    <div class="alan"><label class="et" for="category_id">Kategori</label><div class="girdi"><select id="category_id" name="category_id"><option value="">Seçilmedi</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $post?->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select><x-simge name="chevron-down" class="ok" /></div></div>
    <div class="alan"><label class="et" for="tags">Etiketler</label><div class="girdi"><input id="tags" name="tags" value="{{ old('tags', $post?->tags->pluck('name')->implode(', ')) }}" placeholder="kültür, tarih"></div><p class="ipucu">Virgülle ayır, en fazla 8.</p></div>
</div>