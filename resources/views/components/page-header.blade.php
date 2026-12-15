@props([
    'title' => null,
    'sub' => null,
])

{{-- Header halaman standar: judul + subjudul + slot aksi.
     Isi default slot (mis. tautan "Kembali" atau kicker) dirender di atas judul. --}}
<div class="page-head">
    <div>
        {{ $slot }}
        @if ($title)
            <h2 class="page-title">{{ $title }}</h2>
        @endif
        @if (isset($subHtml))
            <p class="page-sub">{!! $subHtml !!}</p>
        @elseif ($sub)
            <p class="page-sub">{{ $sub }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="page-actions">{{ $actions }}</div>
    @endisset
</div>
