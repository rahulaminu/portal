<x-layouts.admin title="Dashboard Ringkasan Portal">
    <section aria-label="Statistik Portal" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
        <article class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col justify-between gap-gutter-sm">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-on-surface-variant">Berita Terbit</span>
                <span class="material-symbols-outlined text-[22px] text-light-primary" aria-hidden="true">article</span>
            </div>
            <p class="font-display text-display-md text-light-primary tabular-nums">{{ $publishedNewsCount }}</p>
            <span class="font-label text-label-md text-success">Aktif di portal publik</span>
        </article>

        <article class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col justify-between gap-gutter-sm">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-on-surface-variant">Pengumuman Terbit</span>
                <span class="material-symbols-outlined text-[22px] text-light-secondary" aria-hidden="true">campaign</span>
            </div>
            <p class="font-display text-display-md text-light-primary tabular-nums">{{ $publishedAnnouncementsCount }}</p>
            <span class="font-label text-label-md text-light-on-surface-variant">Informasi resmi kampus</span>
        </article>

        <article class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col justify-between gap-gutter-sm">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-on-surface-variant">Draf Menunggu</span>
                <span class="material-symbols-outlined text-[22px] text-warning" aria-hidden="true">edit_document</span>
            </div>
            <p class="font-display text-display-md text-light-primary tabular-nums">{{ $draftCount }}</p>
            <span class="font-label text-label-md text-warning">Belum dipublikasikan</span>
        </article>

        <article class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col justify-between gap-gutter-sm">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-on-surface-variant">Prodi &amp; Fasilitas</span>
                <span class="material-symbols-outlined text-[22px] text-info" aria-hidden="true">school</span>
            </div>
            <p class="font-display text-display-md text-light-primary tabular-nums">{{ $programsCount }} / {{ $facilitiesCount }}</p>
            <span class="font-label text-label-md text-light-on-surface-variant">Program Studi / Fasilitas Aktif</span>
        </article>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
        <div class="lg:col-span-8 flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between">
                <h2 class="font-headline text-headline-sm text-light-primary">Publikasi Terbaru</h2>
                <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary">
                    <span>Kelola Semua Berita</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="w-full overflow-x-auto rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Judul</th>
                            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Jenis</th>
                            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Status</th>
                            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($recentPosts as $post)
                            <tr class="hover:bg-light-surface-container-low transition-colors">
                                <td class="px-gutter-lg py-gutter-md font-body text-body-md text-light-on-surface">{{ $post->title }}</td>
                                <td class="px-gutter-lg py-gutter-md font-body text-body-md text-light-on-surface-variant">
                                    {{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-md {{ $post->status === 'published' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                                        {{ $post->status === 'published' ? 'Terbit' : 'Draf' }}
                                    </span>
                                </td>
                                <td class="px-gutter-lg py-gutter-md font-mono text-mono-md text-light-on-surface-variant tabular-nums">
                                    {{ $post->formattedDate() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-gutter-lg py-gutter-md font-body text-body-md text-light-on-surface-variant">Belum ada artikel.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-4 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-sm text-light-primary">Aksi Cepat Redaksi</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Tambahkan berita resmi atau perbarui pengumuman akademik yang tampil di beranda portal.
            </p>
            <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-10 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors font-label text-label-lg">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span>Tulis Berita Baru</span>
            </a>
            <a href="{{ route('admin.announcements.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low transition-colors font-label text-label-lg">
                <span>Kelola Pengumuman</span>
            </a>
        </div>
    </section>
</x-layouts.admin>
