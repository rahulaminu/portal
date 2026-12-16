@props(['eyebrow' => null, 'title', 'actionUrl' => null, 'actionLabel' => null])

<div class="flex flex-wrap items-end justify-between gap-gutter-md border-b border-light-outline-variant pb-gutter-md">
    <div>
        @if ($eyebrow)
            <span class="font-label text-label-md text-light-secondary uppercase">{{ $eyebrow }}</span>
        @endif
        <h2 class="font-display text-headline-lg text-light-primary">{{ $title }}</h2>
    </div>
    @if ($actionUrl && $actionLabel)
        <a href="{{ $actionUrl }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors">
            <span>{{ $actionLabel }}</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
        </a>
    @endif
</div>
