<x-layouts.app title="Program Studi">
    <section class="bg-light-primary text-light-on-primary py-section-sm border-b border-light-primary-container">
        <div class="max-w-7xl mx-auto px-4 sm:px-page-margin flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-secondary-container uppercase">Akademik</span>
                <h1 class="font-display text-display-md text-light-on-primary">Fakultas &amp; Program Studi</h1>
            </div>
            <form method="GET" action="{{ route('programs.index') }}" class="flex flex-wrap items-center gap-gutter-sm w-full md:w-auto">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari prodi atau fakultas..."
                       class="w-full sm:w-64 px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface">
                <select name="jenjang" aria-label="Filter jenjang"
                        class="px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface">
                    <option value="">Semua Jenjang</option>
                    @foreach (['S1', 'S2', 'Profesi'] as $opt)
                        <option value="{{ $opt }}" @selected($degree === $opt)>{{ $opt }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-gutter-lg py-gutter-sm min-h-10 rounded bg-light-secondary-container text-light-on-secondary-container hover:bg-gold-accent font-label text-label-lg">
                    Cari
                </button>
            </form>
        </div>
    </section>

    <section class="py-section-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-page-margin flex flex-col gap-gutter-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @forelse ($programs as $program)
                    <article class="flex flex-col justify-between h-full rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg gap-gutter-sm">
                        <div class="flex flex-col gap-gutter-xs">
                            <div class="flex items-center justify-between">
                                <span class="material-symbols-outlined text-[28px] text-light-primary" aria-hidden="true">{{ $program->icon ?: 'school' }}</span>
                                <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-md {{ $program->accreditation === 'Unggul' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-info-container text-on-info-container' }}">
                                    {{ $program->accreditation }}
                                </span>
                            </div>
                            <span class="font-mono text-mono-md text-light-on-surface-variant">{{ $program->code }} · {{ $program->degree }}</span>
                            <h2 class="font-title text-title-md text-light-primary">{{ $program->name }}</h2>
                            <p class="font-label text-label-md text-light-secondary">{{ $program->faculty }}</p>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $program->description }}</p>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl text-center">
                        <p class="font-body text-body-lg text-light-on-surface-variant">Program studi tidak ditemukan.</p>
                    </div>
                @endforelse
            </div>

            {{ $programs->links() }}
        </div>
    </section>
</x-layouts.app>
