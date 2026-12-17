<x-layouts.app title="Daftar & Detail Berita">
    <section class="bg-light-primary text-light-on-primary py-section-sm border-b border-light-primary-container">
        <div class="max-w-7xl mx-auto px-4 sm:px-page-margin flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-secondary-container uppercase">Pusat Informasi Kampus</span>
                <h1 class="font-display text-display-md text-light-on-primary">Daftar &amp; Detail Berita</h1>
            </div>
            <form method="GET" action="{{ route('posts.index') }}" class="flex flex-wrap items-center gap-gutter-sm w-full md:w-auto">
                <select name="tipe" aria-label="Filter jenis informasi"
                        class="px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface">
                    <option value="">Semua Informasi</option>
                    <option value="news" @selected($type === 'news')>Berita</option>
                    <option value="announcement" @selected($type === 'announcement')>Pengumuman</option>
                </select>
                <div class="relative flex-1 sm:w-72">
                    <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3 top-2.5 pointer-events-none" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari berita atau pengumuman..."
                           class="w-full pl-10 pr-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface">
                </div>
                <button type="submit" class="px-gutter-lg py-gutter-sm min-h-10 rounded bg-light-secondary-container text-light-on-secondary-container hover:bg-gold-accent font-label text-label-lg">
                    Cari
                </button>
            </form>
        </div>
    </section>

    <section class="py-section-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <aside class="lg:col-span-5 flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
                    <h2 class="font-headline text-headline-sm text-light-primary">Arsip Informasi</h2>
                    <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $posts->total() }} Artikel</span>
                </div>

                <div class="flex flex-col gap-gutter-md">
                    @forelse ($posts as $item)
                        @php $isActive = $activePost && $activePost->id === $item->id; @endphp
                        <a href="{{ route('posts.show', array_filter(['post' => $item, 'q' => $search ?: null, 'tipe' => $type ?: null])) }}"
                           class="text-left flex flex-col gap-gutter-xs p-gutter-lg rounded-md bg-light-surface-container-lowest transition-colors {{ $isActive ? 'border-2 border-light-primary' : 'border border-light-outline-variant hover:border-light-primary' }}">
                            <div class="flex items-center justify-between gap-gutter-sm w-full">
                                <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-md {{ $item->type === 'announcement' ? 'bg-warning-container text-on-warning-container' : 'bg-info-container text-on-info-container' }}">
                                    {{ $item->category }}
                                </span>
                                <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $item->formattedDate() }}</span>
                            </div>
                            <h3 class="font-title text-title-md {{ $isActive ? 'text-light-primary' : 'text-light-on-surface' }}">{{ $item->title }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">
                                {{ $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->content), 110) }}
                            </p>
                        </a>
                    @empty
                        <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
                            <p class="font-body text-body-md text-light-on-surface-variant">Tidak ada berita atau pengumuman yang sesuai.</p>
                        </div>
                    @endforelse
                </div>

                {{ $posts->links() }}
            </aside>

            <article class="lg:col-span-7 rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden">
                @if ($activePost)
                    @if ($activePost->image_path || $activePost->type === 'news')
                        <img src="{{ $activePost->imageUrl() }}" alt="{{ $activePost->title }}" loading="lazy" class="w-full h-64 sm:h-[320px] object-cover bg-light-surface-container-low">
                    @endif
                    <div class="p-6 sm:p-gutter-xl flex flex-col gap-gutter-lg">
                        <header class="flex flex-col gap-gutter-sm border-b border-light-outline-variant pb-gutter-md">
                            <div class="flex flex-wrap items-center gap-gutter-md">
                                <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-md {{ $activePost->type === 'announcement' ? 'bg-warning-container text-on-warning-container' : 'bg-info-container text-on-info-container' }}">
                                    {{ $activePost->category }}
                                </span>
                                <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $activePost->formattedFullDate() }}</span>
                                <span class="font-body text-body-md text-light-on-surface-variant">
                                    Oleh {{ $activePost->author?->name ?? 'Humas Universitas Garut' }}
                                </span>
                            </div>
                            <h2 class="font-display text-display-md text-light-primary">{{ $activePost->title }}</h2>
                        </header>

                        <div class="flex flex-col gap-gutter-md font-body text-body-lg text-light-on-surface max-w-prose">
                            @foreach (preg_split("/\r\n|\n|\r/", trim($activePost->content)) as $paragraph)
                                @if (filled($paragraph))
                                    <p>{{ $paragraph }}</p>
                                @endif
                            @endforeach
                        </div>

                        <footer class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
                            <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                                <span>Kembali ke Beranda</span>
                            </a>
                            <span class="font-mono text-mono-md text-light-on-surface-variant">
                                {{ $activePost->type === 'announcement' ? 'Pengumuman Resmi' : 'Berita Kampus' }}
                            </span>
                        </footer>
                    </div>
                @else
                    <div class="p-gutter-xl text-center">
                        <p class="font-body text-body-lg text-light-on-surface-variant">Pilih artikel di sebelah kiri untuk membaca detail informasi.</p>
                    </div>
                @endif
            </article>
        </div>
    </section>
</x-layouts.app>
