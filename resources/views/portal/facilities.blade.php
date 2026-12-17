<x-layouts.app title="Fasilitas Kampus">
    <section class="bg-light-primary text-light-on-primary py-section-sm border-b border-light-primary-container">
        <div class="max-w-7xl mx-auto px-4 sm:px-page-margin flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-secondary-container uppercase">Sarana &amp; Prasarana</span>
                <h1 class="font-display text-display-md text-light-on-primary">Fasilitas Kampus</h1>
            </div>
            <form method="GET" action="{{ route('facilities.index') }}" class="flex items-center gap-gutter-sm w-full md:w-auto">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari fasilitas..."
                       class="w-full sm:w-64 px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface">
                <button type="submit" class="px-gutter-lg py-gutter-sm min-h-10 rounded bg-light-secondary-container text-light-on-secondary-container hover:bg-gold-accent font-label text-label-lg">
                    Cari
                </button>
            </form>
        </div>
    </section>

    <section class="py-section-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-page-margin flex flex-col gap-gutter-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                @forelse ($facilities as $facility)
                    <article class="flex flex-col rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden">
                        <img src="{{ $facility->imageUrl() }}" alt="{{ $facility->name }}" loading="lazy" class="w-full h-56 object-cover bg-light-surface-container-low">
                        <div class="p-gutter-lg flex flex-col gap-gutter-xs">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-info-container text-on-info-container font-label text-label-md">
                                    {{ $facility->category }}
                                </span>
                                @if ($facility->location)
                                    <span class="font-mono text-mono-md text-light-on-surface-variant">{{ $facility->location }}</span>
                                @endif
                            </div>
                            <h2 class="font-title text-title-md text-light-primary">{{ $facility->name }}</h2>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility->description }}</p>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl text-center">
                        <p class="font-body text-body-lg text-light-on-surface-variant">Fasilitas tidak ditemukan.</p>
                    </div>
                @endforelse
            </div>

            {{ $facilities->links() }}
        </div>
    </section>
</x-layouts.app>
