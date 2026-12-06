@props(['title', 'text' => null, 'icon' => 'inbox'])

<div class="empty">
    <div class="empty-inner">
        <span class="empty-icon"><x-icon :name="$icon" :size="20" /></span>
        <b>{{ $title }}</b>
        @if ($text)<p>{{ $text }}</p>@endif
        {{ $slot }}
    </div>
</div>
