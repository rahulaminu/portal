@props(['post'])

<article class="flex flex-col h-full rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden shadow-sm">
    <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" loading="lazy" class="w-full h-48 object-cover bg-light-surface-container-low">
    <div class="p-gutter-lg flex flex-col flex-1 justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-md text-light-secondary uppercase">{{ $post->category }}</span>
                <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $post->formattedDate() }}</span>
            </div>
            <h3 class="font-title text-title-md text-light-on-surface">
                <a href="{{ route('posts.show', $post) }}" class="hover:text-light-primary transition-colors">
                    {{ $post->title }}
                </a>
            </h3>
            <p class="font-body text-body-md text-light-on-surface-variant">
                {{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}
            </p>
        </div>
        <a href="{{ route('posts.show', $post) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary">
            <span>Baca Selengkapnya</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
        </a>
    </div>
</article>
