@props(['icon' => 'file-text', 'title'])
<div class="kart bos"><x-simge :name="$icon" /><b>{{ $title }}</b><p>{{ $slot }}</p></div>