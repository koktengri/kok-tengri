@if (session('status'))
    <div class="durum-m" role="status"><x-simge name="check" /><span>{{ session('status') }}</span></div>
@endif
@if ($errors->any())
    <div class="durum-m hata" role="alert"><x-simge name="info" /><div>@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div></div>
@endif