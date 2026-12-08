@props(['title', 'text' => null, 'icon' => 'inbox'])

<div class="empty">
    <div class="empty-inner">
       
        <b>{{ $title }}</b>
        @if ($text)<p>{{ $text }}</p>@endif
        {{ $slot }}
    </div>
</div>
