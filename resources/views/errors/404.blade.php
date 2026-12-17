<x-layouts.app title="Halaman Tidak Ditemukan (404)">
    <section class="py-section-lg bg-light-surface">
        <div class="max-w-3xl mx-auto px-4 sm:px-page-margin">
            <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl text-center flex flex-col items-center gap-gutter-md">
                <span class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                    <span class="material-symbols-outlined text-[32px]" aria-hidden="true">search_off</span>
                </span>
                <span class="font-mono text-mono-md text-light-secondary">Kode Status 404</span>
                <h1 class="font-display text-display-md text-light-primary">Halaman Tidak Ditemukan</h1>
                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose">
                    Halaman atau informasi yang Anda cari tidak tersedia, sudah dipindahkan, atau alamat URL tidak sesuai.
                </p>
                <div class="flex flex-wrap items-center justify-center gap-gutter-md pt-gutter-sm">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors font-label text-label-lg">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">home</span>
                        <span>Kembali ke Beranda</span>
                    </a>
                    <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-[44px] rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low transition-colors font-label text-label-lg">
                        <span>Lihat Berita &amp; Pengumuman</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
