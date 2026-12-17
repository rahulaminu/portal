<x-layouts.app title="Profil & Visi-Misi">
    <section class="bg-light-primary text-light-on-primary py-section-sm border-b border-light-primary-container">
        <div class="max-w-7xl mx-auto px-4 sm:px-page-margin flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-secondary-container uppercase">Profil Institusi</span>
            <h1 class="font-display text-display-md text-light-on-primary">{{ $visionPage?->title ?? 'Visi, Misi, dan Sambutan Pimpinan' }}</h1>
        </div>
    </section>

    <section class="py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                @if ($visionPage)
                    <article class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl flex flex-col gap-gutter-md">
                        <span class="font-label text-label-md text-light-secondary uppercase">{{ $visionPage->subtitle ?: 'Visi & Misi' }}</span>
                        <p class="font-body text-body-lg text-light-on-surface-variant">{{ $visionPage->content }}</p>

                        @if (!empty($visionPage->meta['vision']))
                            <div class="p-gutter-lg rounded-md bg-light-surface-container-low border-l-4 border-light-secondary-container">
                                <h2 class="font-title text-title-md text-light-primary mb-1">Visi Universitas</h2>
                                <p class="font-body text-body-lg text-light-on-surface">{{ $visionPage->meta['vision'] }}</p>
                            </div>
                        @endif

                        @if (!empty($visionPage->meta['missions']) && is_array($visionPage->meta['missions']))
                            <div class="flex flex-col gap-gutter-sm">
                                <h2 class="font-title text-title-md text-light-primary">Misi Universitas</h2>
                                <ol class="list-decimal pl-5 flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant">
                                    @foreach ($visionPage->meta['missions'] as $mission)
                                        <li>{{ $mission }}</li>
                                    @endforeach
                                </ol>
                            </div>
                        @endif
                    </article>
                @endif
            </div>

            <div class="lg:col-span-5">
                @if ($welcomePage)
                    <article class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl flex flex-col gap-gutter-md">
                        <img src="{{ $welcomePage->imageUrl() }}" alt="{{ $welcomePage->meta['leader_name'] ?? 'Rektor' }}" loading="lazy" class="w-full h-72 object-cover object-top rounded-md border border-light-outline-variant">
                        <span class="font-label text-label-md text-light-secondary uppercase">{{ $welcomePage->subtitle ?: 'Sambutan Pimpinan' }}</span>
                        <h2 class="font-display text-headline-sm text-light-primary">{{ $welcomePage->title }}</h2>
                        <div class="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
                            @foreach (preg_split("/\r\n|\n|\r/", trim($welcomePage->content)) as $paragraph)
                                @if (filled($paragraph))
                                    <p>{{ $paragraph }}</p>
                                @endif
                            @endforeach
                        </div>
                        <div class="pt-gutter-sm border-t border-light-outline-variant">
                            <p class="font-title text-title-md text-light-primary">{{ $welcomePage->meta['leader_name'] ?? 'Rektor' }}</p>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $welcomePage->meta['leader_title'] ?? config('portal.institution_name') }}</p>
                        </div>
                    </article>
                @endif
            </div>
        </div>
    </section>
</x-layouts.app>
