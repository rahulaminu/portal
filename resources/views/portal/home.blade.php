<x-layouts.app title="Beranda">
    @php
        $slideItems = $slides->map(fn ($slide) => [
            'badge' => $slide->badge ?: 'Informasi Kampus',
            'title' => $slide->title,
            'subtitle' => $slide->subtitle ?: '',
            'button_label' => $slide->button_label ?: 'Jelajahi Program Studi',
            'button_url' => $slide->button_url ?: route('programs.index'),
            'image' => $slide->imageUrl(),
        ])->values();
    @endphp

    <!-- Hero Slider (Alpine.js) -->
    <section aria-label="Sorotan Utama"
             x-data="{
                slides: @js($slideItems),
                current: 0,
                timer: null,
                start() {
                    if (this.slides.length <= 1 || this.timer) return;
                    this.timer = setInterval(() => this.next(), 6000);
                },
                stop() {
                    if (this.timer) {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                },
                init() { this.start(); },
                destroy() { this.stop(); },
                next() { this.current = (this.current + 1) % this.slides.length; },
                prev() { this.current = (this.current - 1 + this.slides.length) % this.slides.length; }
             }"
             @mouseenter="stop()"
             @mouseleave="start()"
             class="relative bg-light-primary overflow-hidden">
        @if ($slideItems->isNotEmpty())
            <div class="max-w-7xl mx-auto px-4 sm:px-page-margin py-section-sm lg:py-section-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                <div class="lg:col-span-6 flex flex-col gap-gutter-lg z-10">
                    <div class="flex flex-col gap-gutter-md">
                        <span class="inline-flex self-start items-center px-gutter-md py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md"
                              x-text="slides[current].badge"></span>
                        <h1 class="font-display text-3xl sm:text-display-lg text-light-on-primary"
                            x-text="slides[current].title"></h1>
                        <p class="font-body text-body-lg text-light-on-primary-container max-w-prose"
                           x-text="slides[current].subtitle"></p>
                    </div>
                    <div class="flex flex-wrap items-center gap-gutter-md">
                        <a :href="slides[current].button_url"
                           class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-light-secondary-container text-light-on-secondary-container hover:bg-gold-accent transition-colors font-label text-label-lg">
                            <span x-text="slides[current].button_label"></span>
                        </a>
                        <a href="{{ route('posts.index') }}"
                           class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded border border-light-on-primary-container text-light-on-primary hover:bg-light-primary-container transition-colors font-label text-label-lg">
                            Berita Kampus
                        </a>
                    </div>

                    <template x-if="slides.length > 1">
                        <div class="flex items-center gap-gutter-md pt-gutter-sm">
                            <button type="button" @click="prev()" aria-label="Slide sebelumnya"
                                    class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-on-primary-container text-light-on-primary hover:bg-light-primary-container transition-colors">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
                            </button>
                            <div class="flex items-center gap-gutter-sm" role="tablist" aria-label="Pilih slide">
                                <template x-for="(slide, index) in slides" :key="index">
                                    <button type="button"
                                            @click="current = index"
                                            :aria-label="'Slide ' + (index + 1)"
                                            :class="current === index ? 'w-8 bg-light-secondary-container' : 'w-2.5 bg-light-on-primary-container opacity-50'"
                                            class="h-2 rounded-full transition-all"></button>
                                </template>
                            </div>
                            <button type="button" @click="next()" aria-label="Slide berikutnya"
                                    class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-on-primary-container text-light-on-primary hover:bg-light-primary-container transition-colors">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
                            </button>
                        </div>
                    </template>
                </div>

                <div class="lg:col-span-6">
                    <div class="rounded-lg overflow-hidden border-2 border-light-secondary-container/40 shadow-lg bg-light-primary-container">
                        <img :src="slides[current].image" :alt="slides[current].title" class="w-full h-64 sm:h-[360px] object-cover">
                    </div>
                </div>
            </div>
        @endif
    </section>

    <!-- Sambutan Pimpinan -->
    @if ($welcomePage)
        <section id="sambutan" class="bg-light-surface-container-lowest border-b border-light-outline-variant py-section-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                <div class="lg:col-span-4 flex justify-center">
                    <div class="w-full max-w-[320px] rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                        <img src="{{ $welcomePage->imageUrl() }}"
                             alt="{{ $welcomePage->meta['leader_name'] ?? 'Pimpinan Universitas Garut' }}"
                             loading="lazy"
                             class="w-full h-[360px] object-cover object-top">
                    </div>
                </div>
                <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                    <span class="font-label text-label-md text-light-secondary uppercase">{{ $welcomePage->subtitle ?: 'Sambutan Pimpinan' }}</span>
                    <h2 class="font-display text-display-md text-light-primary">{{ $welcomePage->title }}</h2>
                    <div class="flex flex-col gap-gutter-sm font-body text-body-lg text-light-on-surface-variant max-w-prose">
                        @foreach (preg_split("/\r\n|\n|\r/", trim($welcomePage->content)) as $paragraph)
                            @if (filled($paragraph))
                                <p>{{ $paragraph }}</p>
                            @endif
                        @endforeach
                    </div>
                    <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
                        <div>
                            <p class="font-title text-title-md text-light-primary">{{ $welcomePage->meta['leader_name'] ?? 'Rektor Universitas Garut' }}</p>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $welcomePage->meta['leader_title'] ?? config('portal.institution_name') }}</p>
                        </div>
                        <a href="{{ route('profile') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors">
                            <span>Profil &amp; Visi-Misi</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Berita & Pengumuman -->
    <section id="pengumuman" class="py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <x-section-heading
                    eyebrow="Kabar Kampus"
                    title="Berita Terkini"
                    :action-url="route('posts.index', ['tipe' => 'news'])"
                    action-label="Lihat Semua Berita"
                />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                    @forelse ($news as $item)
                        <x-news-card :post="$item" />
                    @empty
                        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada berita yang diterbitkan.</p>
                    @endforelse
                </div>
            </div>

            <div class="lg:col-span-4 flex flex-col gap-gutter-lg">
                <x-section-heading
                    eyebrow="Informasi Resmi"
                    title="Pengumuman"
                    :action-url="route('posts.index', ['tipe' => 'announcement'])"
                    action-label="Semua"
                />

                <div class="flex flex-col gap-gutter-md">
                    @forelse ($announcements as $announcement)
                        @php
                            $badgeClass = match (strtolower($announcement->category)) {
                                'penting' => 'bg-warning-container text-on-warning-container',
                                'beasiswa' => 'bg-info-container text-on-info-container',
                                default => 'bg-success-container text-on-success-container',
                            };
                        @endphp
                        <article class="flex flex-col justify-between rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg gap-gutter-sm">
                            <header class="flex flex-col gap-gutter-xs">
                                <div class="flex items-center justify-between gap-gutter-sm">
                                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-md {{ $badgeClass }}">
                                        {{ $announcement->category }}
                                    </span>
                                    <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $announcement->formattedDate() }}</span>
                                </div>
                                <h3 class="font-title text-title-md text-light-on-surface">
                                    <a href="{{ route('posts.show', $announcement) }}" class="hover:text-light-primary transition-colors">
                                        {{ $announcement->title }}
                                    </a>
                                </h3>
                            </header>
                            <p class="font-body text-body-md text-light-on-surface-variant">
                                {{ $announcement->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($announcement->content), 110) }}
                            </p>
                        </article>
                    @empty
                        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman aktif.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- Program Studi -->
    <section id="prodi" class="py-section-lg bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-page-margin flex flex-col gap-gutter-xl">
            <x-section-heading
                eyebrow="Pendidikan Tinggi"
                title="Fakultas & Program Studi Unggulan"
                :action-url="route('programs.index')"
                action-label="Semua Program Studi"
            />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
                @foreach ($programs as $program)
                    <a href="{{ route('programs.index', ['q' => $program->code]) }}"
                       class="group flex flex-col h-full rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg gap-gutter-sm hover:border-light-primary transition-colors">
                        <div class="flex items-center justify-between">
                            <span class="material-symbols-outlined text-[28px] text-light-primary" aria-hidden="true">{{ $program->icon ?: 'school' }}</span>
                            <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-md {{ $program->accreditation === 'Unggul' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-info-container text-on-info-container' }}">
                                {{ $program->accreditation }}
                            </span>
                        </div>
                        <span class="font-mono text-mono-md text-light-on-surface-variant">{{ $program->code }} · {{ $program->degree }}</span>
                        <h3 class="font-title text-title-md text-light-on-surface group-hover:text-light-primary">{{ $program->faculty }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $program->description }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Fasilitas Kampus -->
    <section id="fasilitas" class="py-section-lg bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                <x-section-heading
                    eyebrow="Sarana & Prasarana"
                    title="Fasilitas Penunjang Akademik Modern"
                    :action-url="route('facilities.index')"
                    action-label="Lihat Semua"
                />
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach ($facilities as $facility)
                        <div class="p-gutter-md rounded-md bg-light-surface-container-low border border-light-outline-variant flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-[22px] text-light-primary shrink-0" aria-hidden="true">{{ $facility->icon ?: 'apartment' }}</span>
                            <div>
                                <h3 class="font-title text-title-md text-light-on-surface">{{ $facility->name }}</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($facility->description, 85) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-6">
                @php $featuredFacility = $facilities->first(); @endphp
                <div class="rounded-lg overflow-hidden border border-light-outline-variant shadow-sm">
                    <img src="{{ $featuredFacility ? $featuredFacility->imageUrl() : asset('images/fasilitas-default.svg') }}"
                         alt="{{ $featuredFacility?->name ?? 'Fasilitas Universitas Garut' }}"
                         loading="lazy"
                         class="w-full h-64 sm:h-[380px] object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- Testimoni -->
    <section class="py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-page-margin flex flex-col gap-gutter-xl">
            <div class="text-center max-w-2xl mx-auto flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-secondary uppercase">Suara Sivitas</span>
                <h2 class="font-display text-headline-lg text-light-primary">Testimoni Alumni &amp; Mahasiswa</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($testimonials as $testimonial)
                    <article class="flex flex-col justify-between h-full rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg gap-gutter-md">
                        <p class="font-body text-body-md text-light-on-surface-variant">
                            "{{ $testimonial->quote }}"
                        </p>
                        <div class="pt-gutter-sm border-t border-light-outline-variant">
                            <p class="font-title text-title-md text-light-primary">{{ $testimonial->name }}</p>
                            <p class="font-label text-label-md text-light-on-surface-variant">{{ $testimonial->role_label }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
